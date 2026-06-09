@extends('admin.layouts.app')
@section('title', 'InfluenceHub - User Management')
@section('content')
<div class="max-w-7xl mx-auto space-y-6">

<!-- Toolbar -->
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 bg-white p-4 rounded-xl border border-slate-200 custom-shadow">
                    <div class="relative w-full md:w-80">
                        <i data-feather="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400 w-4 h-4"></i>
                        <input type="text" placeholder="Search users by name, email..." class="w-full pl-9 pr-4 py-2 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition bg-slate-50 hover:bg-white">
                    </div>
                    
                    <div class="flex gap-3 w-full md:w-auto">
                        <select class="border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary bg-slate-50 hover:bg-white cursor-pointer text-slate-600 transition">
                            <option value="">All Roles</option>
                            <option value="influencer">Influencers</option>
                            <option value="brand">Brands</option>
                        </select>
                        <select class="border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary bg-slate-50 hover:bg-white cursor-pointer text-slate-600 transition">
                            <option value="">All Statuses</option>
                            <option value="active">Active</option>
                            <option value="banned">Banned</option>
                        </select>
                        <button class="bg-primary hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-lg shadow-sm transition flex items-center gap-2">
                            <i data-feather="plus" class="w-4 h-4"></i> Add User
                        </button>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-medium tracking-wide">
                                <tr>
                                    <th class="px-6 py-4 font-medium">Name</th>
                                    <th class="px-6 py-4 font-medium">Email</th>
                                    <th class="px-6 py-4 font-medium">Role</th>
                                    <th class="px-6 py-4 font-medium">Status</th>
                                    <th class="px-6 py-4 font-medium text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($users as $user)
                                <tr class="{{ $user->status == 'banned' ? 'bg-rose-50/30 hover:bg-rose-50/50' : 'hover:bg-slate-50/70' }} transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 font-bold flex items-center justify-center text-xs border border-slate-200">
                                                {{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                            <span class="font-semibold text-slate-900">{{ $user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-500">{{ $user->email }}</td>
                                    <td class="px-6 py-4">
                                        @if($user->role == 'influencer')
                                            <span class="bg-indigo-50 text-indigo-700 font-medium px-2.5 py-1 rounded-md text-xs border border-indigo-100">Influencer</span>
                                        @elseif($user->role == 'brand')
                                            <span class="bg-blue-50 text-blue-700 font-medium px-2.5 py-1 rounded-md text-xs border border-blue-100">Brand</span>
                                        @else
                                            <span class="bg-slate-100 text-slate-700 font-medium px-2.5 py-1 rounded-md text-xs border border-slate-200">{{ ucfirst($user->role) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($user->status == 'active')
                                            <span class="bg-emerald-50 text-emerald-700 font-medium px-2.5 py-1 rounded-md text-xs border border-emerald-100 flex items-center w-fit gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active</span>
                                        @else
                                            <span class="bg-rose-50 text-rose-700 font-medium px-2.5 py-1 rounded-md text-xs border border-rose-100 flex items-center w-fit gap-1"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Banned</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            @if($user->status == 'active')
                                                <form action="{{ route('admin.users.ban', $user->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-orange-500 hover:bg-orange-50 rounded-lg transition tooltip" title="Ban User" onclick="return confirm('Are you sure you want to ban this user?')"><i data-feather="shield-off" class="w-4 h-4"></i></button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.users.unban', $user->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="bg-white border border-slate-200 text-slate-600 hover:text-emerald-600 hover:border-emerald-200 hover:bg-emerald-50 font-medium text-xs px-2.5 py-1.5 rounded-lg transition shadow-sm">Unban</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="p-4 border-t border-slate-100 bg-white">
                        {{ $users->links() }}
                    </div>
                </div>

            </div>

</div>
    </main>
@endsection


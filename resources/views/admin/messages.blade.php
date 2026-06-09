@extends('admin.layouts.app')
@section('title', 'InfluenceHub - Messages')
@section('content')
<div class="max-w-7xl mx-auto space-y-6">

<div class="flex flex-col md:flex-row justify-between items-center gap-4 bg-white p-5 rounded-xl border border-slate-200 custom-shadow">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 tracking-tight">Platform Messages</h2>
                        <p class="text-sm text-slate-500 mt-1">Review flagged communication for potential policy violations.</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="bg-orange-50 text-orange-600 border border-orange-200 hover:bg-orange-100 font-medium px-4 py-2 rounded-lg transition text-sm flex items-center gap-2 shadow-sm">
                            <i data-feather="alert-octagon" class="w-4 h-4"></i> Flagged Only
                        </button>
                    </div>
                </div>

                <!-- Messages Table -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-medium tracking-wide">
                                <tr>
                                    <th class="px-6 py-4 font-medium">Sender</th>
                                    <th class="px-6 py-4 font-medium">Receiver</th>
                                    <th class="px-6 py-4 font-medium">Message Snippet</th>
                                    <th class="px-6 py-4 font-medium">Time</th>
                                    <th class="px-6 py-4 font-medium text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                
                                @forelse($messages as $msg)
                                <tr class="{{ $msg->is_flagged ? 'bg-orange-50/20 hover:bg-orange-50/40 border-l-4 border-l-orange-400' : 'hover:bg-slate-50/70 border-l-4 border-l-transparent' }} transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900">{{ $msg->sender->name ?? 'Unknown' }}</span>
                                            <span class="text-[10px] text-slate-400 font-medium capitalize">{{ $msg->sender->role ?? 'User' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900">{{ $msg->receiver->name ?? 'Unknown' }}</span>
                                            <span class="text-[10px] text-slate-400 font-medium capitalize">{{ $msg->receiver->role ?? 'User' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-start gap-2 max-w-sm">
                                            @if($msg->is_flagged)
                                                <i data-feather="alert-triangle" class="w-4 h-4 text-orange-500 shrink-0 mt-0.5" title="Flagged"></i>
                                            @endif
                                            <p class="truncate {{ $msg->is_flagged ? 'text-slate-800' : 'text-slate-600' }}">{{ $msg->content }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-400 text-xs whitespace-nowrap">{{ $msg->created_at->format('M d, h:i A') }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2 text-xs">
                                            <form action="{{ route('admin.messages.review', $msg->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-white border border-slate-200 text-slate-600 hover:text-indigo-600 hover:border-indigo-200 hover:bg-indigo-50 font-medium px-3 py-1.5 rounded-lg transition shadow-sm">Review / Clear Flag</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                        <i data-feather="check-circle" class="w-12 h-12 mx-auto text-emerald-400 mb-4 opacity-50"></i>
                                        <p class="text-lg font-medium">All caught up!</p>
                                        <p class="text-sm mt-1">There are no messages matching the criteria.</p>
                                    </td>
                                </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

</div>
    </main>
@endsection


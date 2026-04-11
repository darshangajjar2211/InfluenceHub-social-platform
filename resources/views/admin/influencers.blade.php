@extends('admin.layouts.app')
@section('title', 'InfluenceHub - Influencers')
@section('content')
<div class="max-w-7xl mx-auto space-y-6">

<!-- Toolbar -->
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 bg-white p-4 rounded-xl border border-slate-200 custom-shadow">
                    <div class="relative w-full md:w-80">
                        <i data-feather="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400 w-4 h-4"></i>
                        <input type="text" placeholder="Search influencers..." class="w-full pl-9 pr-4 py-2 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition bg-slate-50 hover:bg-white">
                    </div>
                    
                    <div class="flex gap-4 items-center">
                        <div class="flex bg-slate-100 p-1 rounded-lg border border-slate-200">
                            <button class="bg-white text-slate-800 shadow-sm rounded flex items-center justify-center p-1.5 px-3 transition" title="Table View">
                                <i data-feather="list" class="w-4 h-4"></i>
                            </button>
                            <button class="text-slate-500 hover:text-slate-800 rounded flex items-center justify-center p-1.5 px-3 transition" title="Grid View">
                                <i data-feather="grid" class="w-4 h-4"></i>
                            </button>
                        </div>
                        <button class="bg-primary hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-lg shadow-sm transition flex items-center gap-2">
                            <i data-feather="download" class="w-4 h-4"></i> Export
                        </button>
                    </div>
                </div>

                <!-- Influencers Table View -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-medium tracking-wide">
                                <tr>
                                    <th class="px-6 py-4 font-medium">Influencer</th>
                                    <th class="px-6 py-4 font-medium">Category</th>
                                    <th class="px-6 py-4 font-medium">Reach</th>
                                    <th class="px-6 py-4 font-medium">Rating</th>
                                    <th class="px-6 py-4 font-medium text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                
                                <tr class="hover:bg-slate-50/70 transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&q=80&w=100&h=100" class="w-10 h-10 rounded-full border border-slate-200 object-cover">
                                            <div>
                                                <p class="font-semibold text-slate-900">Mia Rodriguez</p>
                                                <p class="text-xs text-slate-400">@miastyles</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4"><span class="bg-indigo-50 text-indigo-700 font-medium px-2.5 py-1 rounded-md text-xs border border-indigo-100">Lifestyle</span></td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-800">1.4M</div>
                                        <div class="flex gap-1 text-slate-400 mt-1">
                                            <i data-feather="instagram" class="w-3 h-3 text-pink-500"></i>
                                            <i data-feather="youtube" class="w-3 h-3 text-red-500"></i>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-1 font-semibold text-slate-800">
                                            <i data-feather="star" class="w-4 h-4 text-amber-400 fill-amber-400"></i> 4.9
                                        </div>
                                        <div class="text-xs text-slate-400 mt-0.5">142 reviews</div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button class="bg-white border border-slate-200 text-slate-600 hover:text-indigo-600 hover:border-indigo-200 hover:bg-indigo-50 font-medium text-xs px-3 py-1.5 rounded-lg transition shadow-sm" onclick="openModal('editModal')">Edit</button>
                                            <button class="p-1.5 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-lg transition tooltip" onclick="openModal('deleteInfluencerModal')"><i data-feather="trash-2" class="w-4 h-4"></i></button>
                                        </div>
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50/70 transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&q=80&w=100&h=100" class="w-10 h-10 rounded-full border border-slate-200 object-cover">
                                            <div>
                                                <p class="font-semibold text-slate-900">Jayden Smith</p>
                                                <p class="text-xs text-slate-400">@techjay</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4"><span class="bg-blue-50 text-blue-700 font-medium px-2.5 py-1 rounded-md text-xs border border-blue-100">Technology</span></td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-800">850K</div>
                                        <div class="flex gap-1 text-slate-400 mt-1">
                                            <i data-feather="youtube" class="w-3 h-3 text-red-500"></i>
                                            <i data-feather="twitter" class="w-3 h-3 text-blue-400"></i>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-1 font-semibold text-slate-800">
                                            <i data-feather="star" class="w-4 h-4 text-amber-400 fill-amber-400"></i> 4.7
                                        </div>
                                        <div class="text-xs text-slate-400 mt-0.5">94 reviews</div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button class="bg-white border border-slate-200 text-slate-600 hover:text-indigo-600 hover:border-indigo-200 hover:bg-indigo-50 font-medium text-xs px-3 py-1.5 rounded-lg transition shadow-sm">Edit</button>
                                            <button class="p-1.5 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-lg transition tooltip"><i data-feather="trash-2" class="w-4 h-4"></i></button>
                                        </div>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

</div>
    </main>
@endsection


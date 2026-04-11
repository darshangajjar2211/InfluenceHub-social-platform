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
                                
                                <tr class="bg-orange-50/20 hover:bg-orange-50/40 transition-colors border-l-4 border-l-orange-400 group">
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900">User_1294</span>
                                            <span class="text-[10px] text-slate-400 font-medium">Brand Account</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900">Mia Rodriguez</span>
                                            <span class="text-[10px] text-slate-400 font-medium">Influencer</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-start gap-2 max-w-sm">
                                            <i data-feather="alert-triangle" class="w-4 h-4 text-orange-500 shrink-0 mt-0.5" title="Auto-flagged: Contact info sharing"></i>
                                            <p class="truncate text-slate-800">Please email me directly at my personal address so we can bypass the fee...</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-400 text-xs whitespace-nowrap">Mar 24, 10:42 AM</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2 text-xs">
                                            <button class="bg-white border border-slate-200 text-slate-600 hover:text-indigo-600 hover:border-indigo-200 hover:bg-indigo-50 font-medium px-3 py-1.5 rounded-lg transition shadow-sm">Review</button>
                                            <button class="p-1.5 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-lg transition tooltip"><i data-feather="trash-2" class="w-4 h-4"></i></button>
                                        </div>
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50/70 transition-colors border-l-4 border-l-transparent group">
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900">TechNova Inc</span>
                                            <span class="text-[10px] text-slate-400 font-medium">Brand Account</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900">David Ross</span>
                                            <span class="text-[10px] text-slate-400 font-medium">Influencer</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="max-w-sm">
                                            <p class="truncate text-slate-600">The contract looks great! We will proceed with the escrow payment right away.</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-400 text-xs whitespace-nowrap">Mar 24, 09:15 AM</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2 text-xs">
                                            <button class="bg-white border border-slate-200 text-slate-600 hover:text-indigo-600 hover:border-indigo-200 hover:bg-indigo-50 font-medium px-3 py-1.5 rounded-lg transition shadow-sm">Review</button>
                                            <button class="p-1.5 text-slate-400 hover:text-orange-500 hover:bg-orange-50 rounded-lg transition tooltip" title="Flag manually"><i data-feather="flag" class="w-4 h-4"></i></button>
                                        </div>
                                    </td>
                                </tr>

                                <tr class="bg-orange-50/20 hover:bg-orange-50/40 transition-colors border-l-4 border-l-orange-400 group">
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900">TrendSetter</span>
                                            <span class="text-[10px] text-slate-400 font-medium">Influencer</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900">Unknown Brand</span>
                                            <span class="text-[10px] text-slate-400 font-medium">Brand Account</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-start gap-2 max-w-sm">
                                            <i data-feather="alert-triangle" class="w-4 h-4 text-orange-500 shrink-0 mt-0.5" title="User reported"></i>
                                            <p class="truncate text-slate-800">You need to send me the product first. Add me on telegram @trendsetter...</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-400 text-xs whitespace-nowrap">Mar 23, 11:30 PM</td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2 text-xs">
                                            <button class="bg-white border border-slate-200 text-slate-600 hover:text-indigo-600 hover:border-indigo-200 hover:bg-indigo-50 font-medium px-3 py-1.5 rounded-lg transition shadow-sm">Review</button>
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


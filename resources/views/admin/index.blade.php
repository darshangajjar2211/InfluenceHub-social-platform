@extends('admin.layouts.app')
@section('title', 'InfluenceHub - Admin Dashboard')
@section('content')
<div class="max-w-7xl mx-auto space-y-8">

<div class="flex justify-between items-end">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard</h2>
                        <p class="text-sm text-slate-500 mt-1">Here's an overview of the platform's performance today.</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-medium py-2 px-4 rounded-xl shadow-sm transition flex items-center gap-2">
                            <i data-feather="calendar" class="w-4 h-4 text-slate-400"></i> Last 30 Days <i data-feather="chevron-down" class="w-4 h-4 text-slate-400 ml-2"></i>
                        </button>
                        <button class="bg-primary hover:bg-indigo-700 text-white text-sm font-medium py-2 px-4 rounded-xl shadow-sm hover:shadow-md transition shadow-indigo-500/20 flex items-center gap-2">
                            <i data-feather="download" class="w-4 h-4"></i> Report
                        </button>
                    </div>
                </div>
                
                <!-- Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Card 1 -->
                    <div class="bg-white card-radius p-6 border border-slate-200 custom-shadow hover-lift flex flex-col justify-between h-36">
                        <div class="flex justify-between items-start">
                            <p class="text-sm font-medium text-slate-500">Total Users</p>
                            <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0"><i data-feather="users" class="w-4 h-4"></i></div>
                        </div>
                        <div>
                            <h3 class="text-3xl font-bold text-slate-900 tracking-tight">14,284</h3>
                            <p class="text-emerald-500 text-xs font-semibold mt-1 flex items-center gap-1"><i data-feather="trending-up" class="w-3 h-3"></i> +12.5% vs last month</p>
                        </div>
                    </div>
                    <!-- Card 2 -->
                    <div class="bg-white card-radius p-6 border border-slate-200 custom-shadow hover-lift flex flex-col justify-between h-36">
                        <div class="flex justify-between items-start">
                            <p class="text-sm font-medium text-slate-500">Influencers</p>
                            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-primary flex items-center justify-center shrink-0"><i data-feather="star" class="w-4 h-4"></i></div>
                        </div>
                        <div>
                            <h3 class="text-3xl font-bold text-slate-900 tracking-tight">4,150</h3>
                            <p class="text-emerald-500 text-xs font-semibold mt-1 flex items-center gap-1"><i data-feather="trending-up" class="w-3 h-3"></i> +8.2% vs last month</p>
                        </div>
                    </div>
                    <!-- Card 3 -->
                    <div class="bg-white card-radius p-6 border border-slate-200 custom-shadow hover-lift flex flex-col justify-between h-36">
                        <div class="flex justify-between items-start">
                            <p class="text-sm font-medium text-slate-500">Active Brands</p>
                            <div class="w-8 h-8 rounded-lg bg-pink-50 text-pink-600 flex items-center justify-center shrink-0"><i data-feather="briefcase" class="w-4 h-4"></i></div>
                        </div>
                        <div>
                            <h3 class="text-3xl font-bold text-slate-900 tracking-tight">1,820</h3>
                            <p class="text-emerald-500 text-xs font-semibold mt-1 flex items-center gap-1"><i data-feather="trending-up" class="w-3 h-3"></i> +2.4% vs last month</p>
                        </div>
                    </div>
                    <!-- Card 4 -->
                    <div class="bg-white card-radius p-6 border border-slate-200 custom-shadow hover-lift flex flex-col justify-between h-36">
                        <div class="flex justify-between items-start">
                            <p class="text-sm font-medium text-slate-500">Collab Requests</p>
                            <div class="w-8 h-8 rounded-lg bg-orange-50 text-orange-500 flex items-center justify-center shrink-0"><i data-feather="link-2" class="w-4 h-4"></i></div>
                        </div>
                        <div>
                            <h3 class="text-3xl font-bold text-slate-900 tracking-tight">8,542</h3>
                            <p class="text-slate-400 text-xs font-medium mt-1">In the last 30 days</p>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Line Chart -->
                    <div class="bg-white card-radius shadow-sm border border-slate-200 lg:col-span-2 flex flex-col">
                        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                            <h3 class="font-semibold text-slate-800 text-lg">Growth Dynamics</h3>
                        </div>
                        <div class="p-6 flex-1 min-h-[320px] relative w-full">
                            <canvas id="growthLineChart"></canvas>
                        </div>
                    </div>

                    <!-- Pie Chart -->
                    <div class="bg-white card-radius shadow-sm border border-slate-200 flex flex-col">
                        <div class="p-6 border-b border-slate-100">
                            <h3 class="font-semibold text-slate-800 text-lg">Category Distribution</h3>
                        </div>
                        <div class="p-6 flex-1 relative flex items-center justify-center min-h-[320px]">
                            <canvas id="categoryPieChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Table -->
                <div class="bg-white card-radius shadow-sm border border-slate-200 flex flex-col overflow-hidden mb-10">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-white">
                        <h3 class="font-semibold text-slate-800 text-lg">Recent Activity</h3>
                        <button class="text-sm font-medium text-primary hover:text-indigo-800 transition">View Full Log</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50/50 text-xs uppercase text-slate-500 font-semibold">
                                <tr>
                                    <th class="px-6 py-4 font-medium tracking-wide border-b border-slate-200">User / Actor</th>
                                    <th class="px-6 py-4 font-medium tracking-wide border-b border-slate-200">Action</th>
                                    <th class="px-6 py-4 font-medium tracking-wide border-b border-slate-200">Status</th>
                                    <th class="px-6 py-4 font-medium tracking-wide border-b border-slate-200 text-right">Time</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="px-6 py-4 flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0">
                                            <i data-feather="user" class="w-4 h-4 text-slate-500"></i>
                                        </div>
                                        <span class="font-medium text-slate-900">Elena Rossi</span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">Completed KYC Verification</td>
                                    <td class="px-6 py-4"><span class="bg-emerald-50 text-emerald-700 text-xs font-medium px-2.5 py-1 rounded-md border border-emerald-100">Approved</span></td>
                                    <td class="px-6 py-4 text-right text-slate-400">10 mins ago</td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="px-6 py-4 flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0">
                                            <i data-feather="briefcase" class="w-4 h-4 text-slate-500"></i>
                                        </div>
                                        <span class="font-medium text-slate-900">TechNova Inc</span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">Funded Escrow for "Summer Campaign"</td>
                                    <td class="px-6 py-4"><span class="bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-md border border-blue-100">Funded</span></td>
                                    <td class="px-6 py-4 text-right text-slate-400">1 hour ago</td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="px-6 py-4 flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0">
                                            <i data-feather="alert-circle" class="w-4 h-4 text-slate-500"></i>
                                        </div>
                                        <span class="font-medium text-slate-900">System</span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">Flagged suspicious message from User_1092</td>
                                    <td class="px-6 py-4"><span class="bg-orange-50 text-orange-700 text-xs font-medium px-2.5 py-1 rounded-md border border-orange-100">Action Required</span></td>
                                    <td class="px-6 py-4 text-right text-slate-400">2 hours ago</td>
                                </tr>
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="px-6 py-4 flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center shrink-0">
                                            <i data-feather="star" class="w-4 h-4 text-slate-500"></i>
                                        </div>
                                        <span class="font-medium text-slate-900">Marcus Chen</span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">Updated rate card details</td>
                                    <td class="px-6 py-4"><span class="bg-slate-100 text-slate-600 text-xs font-medium px-2.5 py-1 rounded-md border border-slate-200">Updated</span></td>
                                    <td class="px-6 py-4 text-right text-slate-400">5 hours ago</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

</div>
    </main>
@endsection


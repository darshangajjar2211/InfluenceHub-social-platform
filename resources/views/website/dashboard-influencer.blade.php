@extends('website.layouts.app', ['isDashboard' => true, 'hideHeader' => true, 'hideFooter' => true])
@section('title', 'InfluenceHub - Creator Dashboard')
@section('content')
<!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-slate-200 flex-shrink-0 flex flex-col hidden md:flex">
        <div class="h-20 flex items-center px-6 border-b border-slate-100">
             <a href="{{ route('website.home') }}" class="flex items-center gap-3 w-full group">
                 <svg class="w-10 h-10 flex-shrink-0 transition-transform duration-500 group-hover:scale-110 group-hover:rotate-12" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <defs>
                         <linearGradient id="ihub-grad1-hub" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#4f46e5" /><stop offset="100%" stop-color="#ec4899" /></linearGradient>
                         <linearGradient id="ihub-grad2-hub" x1="100%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#0ea5e9" /><stop offset="100%" stop-color="#8b5cf6" /></linearGradient>
                     </defs>
                     <path d="M50 15 L85 35 L85 75 L50 95 L15 75 L15 35 Z" fill="url(#ihub-grad1-hub)" opacity="0.15"/>
                     <path d="M50 15 L85 35 L85 75 L50 95 L15 75 L15 35 Z" stroke="url(#ihub-grad1-hub)" stroke-width="4" stroke-linejoin="round"/>
                     <circle cx="50" cy="55" r="18" fill="url(#ihub-grad2-hub)"/>
                     <path d="M50 55 L50 15 M50 55 L15 75 M50 55 L85 75" stroke="#ffffff" stroke-width="4" stroke-linecap="round"/>
                     <circle cx="50" cy="15" r="6" fill="#4f46e5"/><circle cx="15" cy="75" r="6" fill="#ec4899"/><circle cx="85" cy="75" r="6" fill="#0ea5e9"/>
                     <circle cx="50" cy="55" r="8" fill="#ffffff"/>
                 </svg>
                 <div class="flex items-center group">
                     <span class="font-poppins text-2xl uppercase leading-none flex items-center tracking-wider transition-all duration-300" style="letter-spacing: 0.08em;">
                         <span class="font-black text-slate-900">INFLUENCE</span>
                         <span class="font-medium text-slate-400 ml-1 opacity-90 group-hover:opacity-100 transition-opacity">HUB</span>
                     </span>
                 </div>
             </a>
        </div>
        
        <div class="p-4 flex-1 overflow-y-auto">
            <nav class="space-y-1">
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-indigo-50 text-indigo-600 font-medium">
                    <i class="fa-solid fa-table-cells-large text-lg"></i> Dashboard
                </a>
                <a href="{{ route('website.profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors">
                    <i class="fa-regular fa-user text-lg"></i> Profile Management
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors justify-between">
                    <div class="flex items-center gap-3"><i class="fa-regular fa-message text-lg"></i> Messages</div>
                    <span class="bg-indigo-600 text-white text-xs font-bold px-2 py-0.5 rounded-full">3</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors justify-between">
                    <div class="flex items-center gap-3"><i class="fa-regular fa-handshake text-lg"></i> Collaboration Requests</div>
                    <span class="bg-pink-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">1</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors">
                    <i class="fa-solid fa-wallet text-lg"></i> Earnings
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors">
                    <i class="fa-solid fa-gear text-lg"></i> Settings
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-200">
            <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50 transition-colors">
                @php
                    $inf = auth()->user()->influencer;
                    $avatar = $inf && $inf->image ? asset('storage/' . $inf->image) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name);
                @endphp
                <img src="{{ $avatar }}" alt="Avatar" class="w-10 h-10 rounded-full object-cover shadow-sm">
                <div class="flex-1 min-w-0 cursor-pointer">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline m-0 p-0">
                    @csrf
                    <button type="submit" class="text-slate-400 hover:text-rose-500 transition-colors" title="Logout">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Header -->
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-6 flex-shrink-0">
            <div class="flex items-center gap-4">
                <button class="md:hidden text-slate-500 hover:text-indigo-600"><i class="fa-solid fa-bars text-xl"></i></button>
                <h2 class="text-xl font-poppins font-bold text-slate-800 hidden sm:block">Creator Dashboard</h2>
            </div>
            <div class="flex items-center gap-4">
                <div class="relative">
                    <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 bg-slate-100 border-none rounded-full text-sm focus:ring-2 focus:ring-indigo-500 w-48 sm:w-64">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-2.5 text-slate-400 text-sm"></i>
                </div>
                <button class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center relative hover:bg-slate-200 transition-colors">
                    <i class="fa-regular fa-bell"></i>
                    <span class="absolute top-0 right-0 w-2.5 h-2.5 bg-pink-500 rounded-full border-2 border-white"></span>
                </button>
            </div>
        </header>

        <!-- Content Auto-scroll -->
        <div class="flex-1 overflow-y-auto p-6 lg:p-10 font-inter">
            
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-poppins font-bold text-slate-800">Welcome back, {{ explode(' ', auth()->user()->name)[0] }}! 👋</h1>
                    <p class="text-slate-500 mt-1 text-sm">Here is what's happening with your profile today.</p>
                </div>
                <button class="btn-primary px-5 py-2.5 rounded-xl font-medium shadow-sm text-sm flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Add New Package
                </button>
            </div>

            <!-- Stats Row -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Stat 1 -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <i class="fa-solid fa-users text-xl"></i>
                        </div>
                        <span class="flex items-center text-emerald-600 text-sm font-medium bg-emerald-50 px-2 py-1 rounded-lg">
                            <i class="fa-solid fa-arrow-trend-up mr-1 text-xs"></i> 2.4%
                        </span>
                    </div>
                    <p class="text-slate-500 text-sm font-medium mb-1">Total Followers</p>
                    <h3 class="text-2xl font-poppins font-bold text-slate-800">{{ auth()->user()->influencer ? number_format(auth()->user()->influencer->followers) : '0' }}</h3>
                </div>

                <!-- Stat 2 -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center">
                            <i class="fa-solid fa-wallet text-xl"></i>
                        </div>
                        <span class="flex items-center text-emerald-600 text-sm font-medium bg-emerald-50 px-2 py-1 rounded-lg">
                            <i class="fa-solid fa-arrow-trend-up mr-1 text-xs"></i> 12.5%
                        </span>
                    </div>
                    <p class="text-slate-500 text-sm font-medium mb-1">Monthly Earnings</p>
                    <h3 class="text-2xl font-poppins font-bold text-slate-800">₹1,24,500</h3>
                </div>

                <!-- Stat 3 -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i class="fa-regular fa-handshake text-xl"></i>
                        </div>
                        <span class="flex items-center text-slate-500 text-sm font-medium bg-slate-100 px-2 py-1 rounded-lg">
                            New: 3
                        </span>
                    </div>
                    <p class="text-slate-500 text-sm font-medium mb-1">Active Collabs</p>
                    <h3 class="text-2xl font-poppins font-bold text-slate-800">8</h3>
                </div>
            </div>

            <!-- Main Flex Layout -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
                
                <!-- Col 1: Requests -->
                <div class="xl:col-span-2 space-y-8">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                            <h3 class="font-poppins font-bold text-lg text-slate-800">Recent Requests</h3>
                            <a href="#" class="text-indigo-600 text-sm font-medium hover:underline">View All</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                                        <th class="px-6 py-4 font-medium">Brand</th>
                                        <th class="px-6 py-4 font-medium">Package</th>
                                        <th class="px-6 py-4 font-medium">Budget</th>
                                        <th class="px-6 py-4 font-medium">Status</th>
                                        <th class="px-6 py-4"></th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm divide-y divide-slate-100">
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center text-orange-600 font-bold">G</div>
                                                <span class="font-semibold text-slate-800">GlowTech Beauty</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">Instagram Reel</td>
                                        <td class="px-6 py-4 font-medium text-slate-800">₹15,000</td>
                                        <td class="px-6 py-4">
                                            <span class="bg-amber-100 text-amber-700 px-2.5 py-1 rounded-full text-xs font-semibold">Pending</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-indigo-100 transition-colors">Review</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-sky-100 flex items-center justify-center text-sky-600 font-bold">A</div>
                                                <span class="font-semibold text-slate-800">Aura Fashion</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">TikTok Video Series</td>
                                        <td class="px-6 py-4 font-medium text-slate-800">₹32,000</td>
                                        <td class="px-6 py-4">
                                            <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full text-xs font-semibold">Accepted</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-slate-400 hover:text-indigo-600 transition-colors"><i class="fa-solid fa-ellipsis-vertical text-lg"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">Z</div>
                                                <span class="font-semibold text-slate-800">Zeno Athletics</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">Youtube Integration</td>
                                        <td class="px-6 py-4 font-medium text-slate-800">₹20,000</td>
                                        <td class="px-6 py-4">
                                            <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full text-xs font-semibold">In Progress</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-slate-400 hover:text-indigo-600 transition-colors"><i class="fa-solid fa-ellipsis-vertical text-lg"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Profile Completeness & Messages -->
                <div class="space-y-8 xl:col-span-1">
                    <!-- Profile Completeness -->
                    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl p-6 text-white shadow-md relative overflow-hidden">
                        <i class="fa-solid fa-bolt absolute -right-4 -bottom-4 text-white/10 text-9xl"></i>
                        <h3 class="font-poppins font-bold text-lg mb-2 relative z-10">Profile Completeness</h3>
                        <p class="text-indigo-100 text-sm mb-4 relative z-10">Your profile is 85% complete. Add your media kit to reach 100%.</p>
                        <div class="w-full bg-black/20 rounded-full h-2 mb-4 relative z-10">
                            <div class="bg-white h-2 rounded-full" style="width: 85%"></div>
                        </div>
                        <button class="bg-white text-indigo-600 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-colors relative z-10 w-full">Upload Media Kit</button>
                    </div>

                    <!-- Messages -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
                        <div class="p-5 border-b border-slate-100 flex justify-between items-center">
                            <h3 class="font-poppins font-bold text-slate-800">Unread Messages</h3>
                            <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-2 py-0.5 rounded-full">3</span>
                        </div>
                        <div class="divide-y divide-slate-100">
                            <!-- Msg 1 -->
                            <div class="p-4 flex gap-3 hover:bg-slate-50 transition-colors cursor-pointer">
                                <div class="w-10 h-10 rounded-full bg-slate-200 flex-shrink-0 relative">
                                    <img src="https://ui-avatars.com/api/?name=Sarah+J" class="w-full h-full rounded-full">
                                    <span class="absolute right-0 bottom-0 w-2.5 h-2.5 bg-emerald-500 border-2 border-white rounded-full"></span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-center mb-0.5">
                                        <p class="font-semibold text-sm text-slate-800 truncate">Sarah @ GlowTech</p>
                                        <span class="text-xs text-indigo-600 font-medium whitespace-nowrap">2m ago</span>
                                    </div>
                                    <p class="text-xs text-slate-600 font-medium truncate">Hey Elena! We loved your recent post and would like to...</p>
                                </div>
                            </div>
                            <!-- Msg 2 -->
                            <div class="p-4 flex gap-3 hover:bg-slate-50 transition-colors cursor-pointer opacity-70">
                                <div class="w-10 h-10 rounded-full bg-slate-200 flex-shrink-0 relative">
                                    <img src="https://ui-avatars.com/api/?name=Mark+M" class="w-full h-full rounded-full">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-center mb-0.5">
                                        <p class="font-semibold text-sm text-slate-800 truncate">Mark @ Zeno</p>
                                        <span class="text-xs text-slate-400 whitespace-nowrap">Yesterday</span>
                                    </div>
                                    <p class="text-xs text-slate-500 truncate">The script looks perfect. Let's proceed with shooting.</p>
                                </div>
                            </div>
                        </div>
                        <a href="#" class="block p-3 text-center text-sm font-medium text-indigo-600 hover:bg-indigo-50 transition-colors border-t border-slate-100">See all messages</a>
                    </div>
                </div>

            </div>

        </div>
    </main>
@endsection

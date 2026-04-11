@extends('website.layouts.app', ['isDashboard' => true, 'hideHeader' => true, 'hideFooter' => true])
@section('title', 'InfluenceHub - Brand Dashboard')
@section('content')
<!-- Sidebar -->
    <aside class="w-64 bg-slate-900 border-r border-slate-800 flex-shrink-0 flex flex-col hidden md:flex text-slate-300">
        <div class="h-20 flex items-center px-6 border-b border-slate-800">
             <a href="{{ route('website.home') }}" class="flex items-center gap-3 w-full group">
                 <svg class="w-10 h-10 flex-shrink-0 transition-transform duration-500 group-hover:scale-110 group-hover:rotate-12" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <defs>
                         <linearGradient id="ihub-grad1-brand" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#6366f1" /><stop offset="100%" stop-color="#f472b6" /></linearGradient>
                         <linearGradient id="ihub-grad2-brand" x1="100%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#38bdf8" /><stop offset="100%" stop-color="#a855f7" /></linearGradient>
                     </defs>
                     <path d="M50 15 L85 35 L85 75 L50 95 L15 75 L15 35 Z" fill="url(#ihub-grad1-brand)" opacity="0.2"/>
                     <path d="M50 15 L85 35 L85 75 L50 95 L15 75 L15 35 Z" stroke="url(#ihub-grad1-brand)" stroke-width="4" stroke-linejoin="round"/>
                     <circle cx="50" cy="55" r="18" fill="url(#ihub-grad2-brand)"/>
                     <path d="M50 55 L50 15 M50 55 L15 75 M50 55 L85 75" stroke="#0f172a" stroke-width="4" stroke-linecap="round"/>
                     <circle cx="50" cy="15" r="6" fill="#a855f7"/><circle cx="15" cy="75" r="6" fill="#f472b6"/><circle cx="85" cy="75" r="6" fill="#38bdf8"/>
                     <circle cx="50" cy="55" r="8" fill="#ffffff"/>
                 </svg>
                 <div class="flex items-center group">
                     <span class="font-poppins text-2xl uppercase leading-none flex items-center tracking-wider transition-all duration-300" style="letter-spacing: 0.08em;">
                         <span class="font-black text-white">INFLUENCE</span>
                         <span class="font-medium text-slate-400 ml-1 opacity-90 group-hover:opacity-100 transition-opacity">HUB</span>
                     </span>
                 </div>
             </a>
        </div>
        
        <div class="p-4 flex-1 overflow-y-auto">
            <span class="text-xs uppercase tracking-wider font-bold text-slate-500 ml-4 mb-2 block">Menu</span>
            <nav class="space-y-1 mb-8">
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-indigo-600/10 text-indigo-400 font-medium">
                    <i class="fa-solid fa-table-cells-large text-lg"></i> Overview
                </a>
                <a href="{{ route('website.influencers') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition-colors">
                    <i class="fa-solid fa-magnifying-glass text-lg"></i> Discover Creators
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition-colors">
                    <i class="fa-solid fa-bullhorn text-lg"></i> My Campaigns
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition-colors justify-between">
                    <div class="flex items-center gap-3"><i class="fa-regular fa-message text-lg"></i> Messages</div>
                    <span class="bg-indigo-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">5</span>
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition-colors">
                    <i class="fa-regular fa-bookmark text-lg"></i> Saved Lists
                </a>
            </nav>

            <span class="text-xs uppercase tracking-wider font-bold text-slate-500 ml-4 mb-2 block">Finance & Settings</span>
            <nav class="space-y-1">
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition-colors">
                    <i class="fa-solid fa-wallet text-lg"></i> Billing
                </a>
                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition-colors">
                    <i class="fa-solid fa-gear text-lg"></i> Brand Settings
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-800">
            <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-800 transition-colors">
                @php
                    $brand = auth()->user()->brand;
                    $companyName = $brand ? $brand->company_name : auth()->user()->name;
                    $logo = $brand && $brand->logo ? asset('storage/' . $brand->logo) : null;
                @endphp
                @if($logo)
                    <img src="{{ $logo }}" class="w-10 h-10 rounded-lg object-cover bg-white">
                @else
                    <div class="w-10 h-10 rounded-lg bg-pink-100 flex items-center justify-center text-pink-600 font-bold text-lg">{{ strtoupper(substr($companyName, 0, 1)) }}</div>
                @endif
                <div class="flex-1 min-w-0 cursor-pointer">
                    <p class="text-sm font-semibold text-white truncate">{{ $companyName }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline m-0 p-0">
                    @csrf
                    <button type="submit" class="text-slate-500 hover:text-rose-400 transition-colors" title="Logout">
                        <i class="fa-solid fa-right-from-bracket"></i>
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
                <h2 class="text-xl font-poppins font-bold text-slate-800 hidden sm:block">Brand Hub</h2>
            </div>
            <div class="flex items-center gap-4">
                <button class="btn-primary px-5 py-2.5 rounded-full font-medium shadow-sm text-sm hidden sm:flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Post Campaign
                </button>
                <div class="h-8 w-px bg-slate-200 hidden sm:block"></div>
                <button class="w-10 h-10 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center relative hover:bg-slate-200 transition-colors">
                    <i class="fa-regular fa-bell"></i>
                </button>
            </div>
        </header>

        <!-- Content Auto-scroll -->
        <div class="flex-1 overflow-y-auto p-6 lg:p-10 font-inter">
            
            <!-- Welcome Info -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-poppins font-bold text-slate-800">Welcome, {{ auth()->user()->brand ? auth()->user()->brand->company_name : explode(' ', auth()->user()->name)[0] }}! 👋</h1>
                    <p class="text-slate-500 mt-1 text-sm">Track your ongoing collaborations and creator performance.</p>
                </div>
                <div class="bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm text-sm font-medium text-slate-600 flex items-center gap-2">
                    <i class="fa-regular fa-calendar text-slate-400"></i> Last 30 Days <i class="fa-solid fa-chevron-down text-xs ml-1"></i>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <!-- Stat 1 -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)]">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-slate-500 text-sm font-medium">Active Campaigns</p>
                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <i class="fa-solid fa-bullhorn text-sm"></i>
                        </div>
                    </div>
                    <div class="flex items-end gap-2">
                        <h3 class="text-2xl font-poppins font-bold text-slate-800">4</h3>
                    </div>
                </div>

                <!-- Stat 2 -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)]">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-slate-500 text-sm font-medium">Creators Hired</p>
                        <div class="w-8 h-8 rounded-lg bg-pink-50 text-pink-600 flex items-center justify-center">
                            <i class="fa-solid fa-users text-sm"></i>
                        </div>
                    </div>
                    <div class="flex items-end gap-2">
                        <h3 class="text-2xl font-poppins font-bold text-slate-800">12</h3>
                        <span class="text-emerald-500 text-xs font-semibold mb-1">+2 this week</span>
                    </div>
                </div>

                <!-- Stat 3 -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)]">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-slate-500 text-sm font-medium">Total Spend (30d)</p>
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i class="fa-solid fa-dollar-sign text-sm"></i>
                        </div>
                    </div>
                    <div class="flex items-end gap-2">
                        <h3 class="text-2xl font-poppins font-bold text-slate-800">₹1.8L</h3>
                    </div>
                </div>

                <!-- Stat 4 -->
                <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.05)]">
                    <div class="flex justify-between items-start mb-2">
                        <p class="text-slate-500 text-sm font-medium">Est. Engagement</p>
                        <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i class="fa-solid fa-chart-line text-sm"></i>
                        </div>
                    </div>
                    <div class="flex items-end gap-2">
                        <h3 class="text-2xl font-poppins font-bold text-slate-800">2.4M</h3>
                        <span class="text-emerald-500 text-xs font-semibold mb-1">+14%</span>
                    </div>
                </div>
            </div>

            <!-- Two Columns Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Sent Requests / Ongoing Hires -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col h-[500px]">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50 rounded-t-2xl">
                        <h3 class="font-poppins font-bold text-lg text-slate-800">Sent Requests</h3>
                        <a href="#" class="text-indigo-600 text-sm font-medium hover:underline">View All</a>
                    </div>
                    <div class="flex-1 overflow-y-auto p-2">
                        <div class="divide-y divide-slate-100">
                            <!-- Request 1 -->
                            <div class="p-4 hover:bg-slate-50 transition-colors rounded-xl flex items-center justify-between group">
                                <div class="flex gap-4 items-center">
                                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=150&h=150" class="w-12 h-12 rounded-xl object-cover">
                                    <div>
                                        <h4 class="font-semibold text-slate-800">Elena Rodriguez</h4>
                                        <p class="text-xs text-slate-500 mt-0.5">Summer Skincare Routine (Reel)</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="bg-amber-100 text-amber-700 px-2.5 py-1 rounded-full text-xs font-bold inline-block mb-1">Pending</span>
                                    <p class="text-xs font-medium text-slate-500">₹15,000</p>
                                </div>
                            </div>

                            <!-- Request 2 -->
                            <div class="p-4 hover:bg-slate-50 transition-colors rounded-xl flex items-center justify-between group">
                                <div class="flex gap-4 items-center">
                                    <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&q=80&w=150&h=150" class="w-12 h-12 rounded-xl object-cover">
                                    <div>
                                        <h4 class="font-semibold text-slate-800">Sarah Jenkins</h4>
                                        <p class="text-xs text-slate-500 mt-0.5">Fitness App Promo</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full text-xs font-bold inline-block mb-1">Accepted</span>
                                    <p class="text-xs font-medium text-slate-500">₹22,000</p>
                                </div>
                            </div>

                            <!-- Request 3 -->
                            <div class="p-4 hover:bg-slate-50 transition-colors rounded-xl flex items-center justify-between group">
                                <div class="flex gap-4 items-center">
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=150&h=150" class="w-12 h-12 rounded-xl object-cover">
                                    <div>
                                        <h4 class="font-semibold text-slate-800">Marcus Chen</h4>
                                        <p class="text-xs text-slate-500 mt-0.5">Gadget Review Video</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="bg-indigo-100 text-indigo-700 px-2.5 py-1 rounded-full text-xs font-bold inline-block mb-1">In Draft</span>
                                    <p class="text-xs font-medium text-slate-500">₹45,000</p>
                                </div>
                            </div>
                            
                            <!-- Request 4 -->
                            <div class="p-4 hover:bg-slate-50 transition-colors rounded-xl flex items-center justify-between group">
                                <div class="flex gap-4 items-center">
                                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80&w=150&h=150" class="w-12 h-12 rounded-xl object-cover">
                                    <div>
                                        <h4 class="font-semibold text-slate-800">Anita Rose</h4>
                                        <p class="text-xs text-slate-500 mt-0.5">Lipstick Launch Series</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="bg-rose-100 text-rose-700 px-2.5 py-1 rounded-full text-xs font-bold inline-block mb-1">Declined</span>
                                    <p class="text-xs font-medium text-slate-500">₹30,000</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shortlisted / Discover Widget -->
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col h-[500px]">
                    <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50 rounded-t-2xl">
                        <h3 class="font-poppins font-bold text-lg text-slate-800">Your Shortlist</h3>
                        <a href="{{ route('website.influencers') }}" class="text-indigo-600 text-sm font-medium hover:underline">Find More</a>
                    </div>
                    
                    <div class="p-6 flex-1 overflow-y-auto">
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Shortlisted Mini Card 1 -->
                            <div class="border border-slate-200 rounded-xl p-3 hover:border-indigo-300 transition-colors text-center group cursor-pointer relative">
                                <button class="absolute top-2 right-2 text-slate-400 group-hover:text-rose-500 transition-colors"><i class="fa-solid fa-heart"></i></button>
                                <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&q=80&w=150&h=150" class="w-14 h-14 rounded-full mx-auto object-cover mb-2 border-2 border-white shadow-sm">
                                <h4 class="font-semibold text-slate-800 text-sm truncate">Julian Ford</h4>
                                <p class="text-[10px] text-slate-500 uppercase tracking-widest mb-2">Travel</p>
                                <span class="bg-slate-100 text-slate-700 text-xs px-2 py-0.5 rounded-md font-medium"><i class="fa-brands fa-youtube mr-1 text-red-500"></i>2.1M</span>
                            </div>

                            <!-- Shortlisted Mini Card 2 -->
                            <div class="border border-slate-200 rounded-xl p-3 hover:border-indigo-300 transition-colors text-center group cursor-pointer relative">
                                <button class="absolute top-2 right-2 text-slate-400 group-hover:text-rose-500 transition-colors"><i class="fa-solid fa-heart"></i></button>
                                <img src="https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?auto=format&fit=crop&q=80&w=150&h=150" class="w-14 h-14 rounded-full mx-auto object-cover mb-2 border-2 border-white shadow-sm">
                                <h4 class="font-semibold text-slate-800 text-sm truncate">Tyler Webb</h4>
                                <p class="text-[10px] text-slate-500 uppercase tracking-widest mb-2">Gaming</p>
                                <span class="bg-slate-100 text-slate-700 text-xs px-2 py-0.5 rounded-md font-medium"><i class="fa-brands fa-twitch mr-1 text-purple-600"></i>890K</span>
                            </div>
                            
                            <!-- Add New Card -->
                            <a href="{{ route('website.influencers') }}" class="border-2 border-dashed border-slate-200 rounded-xl flex flex-col items-center justify-center text-slate-400 hover:text-indigo-600 hover:border-indigo-300 hover:bg-slate-50 transition-colors min-h-[160px]">
                                <i class="fa-solid fa-plus text-2xl mb-2"></i>
                                <span class="text-sm font-medium">Add to list</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </main>
@endsection

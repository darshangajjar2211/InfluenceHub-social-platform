@extends('website.layouts.app')
@section('title', 'InfluenceHub - Explore Creators')
@section('content')

<!-- Page Header & Search -->
    <div class="bg-off-white border-b border-slate-200 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <br><br><br><br>
                    <h1 class="text-3xl font-poppins font-bold text-slate-800">Explore Creators</h1>
                    <p class="text-slate-500 mt-1">Find the perfect match from 50,000+ verified influencers.</p>
                </div>
                
                <div class="flex flex-1 max-w-lg">
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-magnifying-glass text-slate-400"></i>
                        </div>
                        <input type="text" class="block w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg leading-5 bg-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" placeholder="Search by name, niche, or keywords...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Sidebar Filters -->
            <div class="w-full lg:w-64 flex-shrink-0">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sticky top-28">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-poppins font-bold text-lg text-slate-800">Filters</h2>
                        <button class="text-sm text-indigo-600 font-medium hover:text-indigo-800">Clear All</button>
                    </div>

                    <!-- Category Filter -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-slate-700 mb-3 text-sm uppercase tracking-wide">Category</h3>
                        <div class="space-y-2.5">
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 h-4 w-4" checked>
                                <span class="ml-3 text-sm text-slate-600">Fashion (2.4k)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 h-4 w-4">
                                <span class="ml-3 text-sm text-slate-600">Tech (1.8k)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 h-4 w-4" checked>
                                <span class="ml-3 text-sm text-slate-600">Fitness (3.1k)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 h-4 w-4">
                                <span class="ml-3 text-sm text-slate-600">Gaming (4.5k)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 h-4 w-4">
                                <span class="ml-3 text-sm text-slate-600">Food (1.2k)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Platform Filter -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-slate-700 mb-3 text-sm uppercase tracking-wide">Platform</h3>
                        <div class="space-y-2.5">
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox text-pink-500 rounded border-slate-300 focus:ring-pink-500 h-4 w-4" checked>
                                <span class="ml-3 text-sm text-slate-600 flex items-center gap-2"><i class="fa-brands fa-instagram text-pink-500"></i> Instagram</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox text-red-500 rounded border-slate-300 focus:ring-red-500 h-4 w-4" checked>
                                <span class="ml-3 text-sm text-slate-600 flex items-center gap-2"><i class="fa-brands fa-youtube text-red-500"></i> YouTube</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="form-checkbox text-slate-900 rounded border-slate-300 focus:ring-slate-900 h-4 w-4">
                                <span class="ml-3 text-sm text-slate-600 flex items-center gap-2"><i class="fa-brands fa-tiktok text-slate-800"></i> TikTok</span>
                            </label>
                        </div>
                    </div>

                    <!-- Followers Filter -->
                    <div>
                        <h3 class="font-semibold text-slate-700 mb-3 text-sm uppercase tracking-wide">Followers</h3>
                        <div class="space-y-2.5">
                            <label class="flex items-center">
                                <input type="radio" name="followers" class="form-radio text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                                <span class="ml-3 text-sm text-slate-600">Nano (1k - 10k)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="followers" class="form-radio text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                                <span class="ml-3 text-sm text-slate-600">Micro (10k - 50k)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="followers" class="form-radio text-indigo-600 focus:ring-indigo-500 h-4 w-4" checked>
                                <span class="ml-3 text-sm text-slate-600">Mid-tier (50k - 500k)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="followers" class="form-radio text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                                <span class="ml-3 text-sm text-slate-600">Macro (500k - 1M)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="followers" class="form-radio text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                                <span class="ml-3 text-sm text-slate-600">Mega (1M+)</span>
                            </label>
                        </div>
                    </div>
                    
                    <button class="w-full btn-primary py-2.5 rounded-lg mt-8 font-medium">Apply Filters</button>

                </div>
            </div>

            <!-- Influencer Grid -->
            <div class="flex-1">
                
                <div class="flex justify-between items-center mb-6">
                    <p class="text-slate-600 text-sm">Showing <strong>24</strong> verified creators</p>
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-slate-500">Sort by:</label>
                        <select class="border-slate-300 rounded-md text-sm text-slate-700 focus:ring-indigo-500 focus:border-indigo-500 border py-1.5 pl-3 pr-8">
                            <option>Relevance</option>
                            <option>Most Followers</option>
                            <option>Highest Engagement</option>
                            <option>Newest</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Card 1 -->
                    <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md border border-slate-200 hover:border-indigo-100 transition-all duration-300 card-wrapper flex flex-col">
                        <div class="relative overflow-hidden rounded-xl mb-4 h-48">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=400&h=400" alt="Elena Rodriguez" class="w-full h-full object-cover card-hover-scale">
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-indigo-600 shadow-sm flex items-center gap-1">
                                <i class="fa-solid fa-star text-amber-400"></i> 4.9
                            </div>
                        </div>
                        <div class="flex flex-col flex-grow">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-poppins font-bold text-lg text-slate-800 truncate">Elena Rodriguez</h3>
                                <i class="fa-solid fa-circle-check text-indigo-500 mt-1" title="Verified"></i>
                            </div>
                            <p class="text-sm text-slate-500 mb-3">Fashion & Lifestyle</p>
                            <div class="flex flex-wrap gap-2 mb-5">
                                <span class="bg-pink-50 text-pink-600 text-xs px-2.5 py-1 rounded-md font-medium"><i class="fa-brands fa-instagram mr-1"></i> 1.2M</span>
                                <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-md font-medium"><i class="fa-brands fa-tiktok mr-1"></i> 850K</span>
                            </div>
                            <a href="{{ route('website.profile') }}" class="w-full btn-outline py-2 rounded-xl font-medium text-sm text-center block mt-auto">View Profile</a>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md border border-slate-200 hover:border-indigo-100 transition-all duration-300 card-wrapper flex flex-col">
                        <div class="relative overflow-hidden rounded-xl mb-4 h-48">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=400&h=400" alt="Marcus Chen" class="w-full h-full object-cover card-hover-scale">
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-indigo-600 shadow-sm flex items-center gap-1">
                                <i class="fa-solid fa-star text-amber-400"></i> 5.0
                            </div>
                        </div>
                        <div class="flex flex-col flex-grow">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-poppins font-bold text-lg text-slate-800 truncate">Marcus Chen</h3>
                                <i class="fa-solid fa-circle-check text-indigo-500 mt-1" title="Verified"></i>
                            </div>
                            <p class="text-sm text-slate-500 mb-3">Tech Reviewer</p>
                            <div class="flex flex-wrap gap-2 mb-5">
                                <span class="bg-red-50 text-red-600 text-xs px-2.5 py-1 rounded-md font-medium"><i class="fa-brands fa-youtube mr-1"></i> 3.5M</span>
                                <span class="bg-slate-800 text-white text-xs px-2.5 py-1 rounded-md font-medium"><i class="fa-brands fa-x-twitter mr-1"></i> 500K</span>
                            </div>
                            <a href="profile" class="w-full btn-outline py-2 rounded-xl font-medium text-sm text-center block mt-auto">View Profile</a>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md border border-slate-200 hover:border-indigo-100 transition-all duration-300 card-wrapper flex flex-col">
                        <div class="relative overflow-hidden rounded-xl mb-4 h-48">
                            <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&q=80&w=400&h=400" alt="Sarah Jenkins" class="w-full h-full object-cover card-hover-scale">
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-indigo-600 shadow-sm flex items-center gap-1">
                                <i class="fa-solid fa-star text-amber-400"></i> 4.8
                            </div>
                        </div>
                        <div class="flex flex-col flex-grow">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-poppins font-bold text-lg text-slate-800 truncate">Sarah Jenkins</h3>
                                <i class="fa-solid fa-circle-check text-indigo-500 mt-1" title="Verified"></i>
                            </div>
                            <p class="text-sm text-slate-500 mb-3">Health & Fitness</p>
                            <div class="flex flex-wrap gap-2 mb-5">
                                <span class="bg-pink-50 text-pink-600 text-xs px-2.5 py-1 rounded-md font-medium"><i class="fa-brands fa-instagram mr-1"></i> 890K</span>
                                <span class="bg-red-50 text-red-600 text-xs px-2.5 py-1 rounded-md font-medium"><i class="fa-brands fa-youtube mr-1"></i> 1.1M</span>
                            </div>
                            <a href="{{ route('website.profile') }}" class="w-full btn-outline py-2 rounded-xl font-medium text-sm text-center block mt-auto">View Profile</a>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md border border-slate-200 hover:border-indigo-100 transition-all duration-300 card-wrapper flex flex-col">
                        <div class="relative overflow-hidden rounded-xl mb-4 h-48">
                            <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&q=80&w=400&h=400" alt="Julian Ford" class="w-full h-full object-cover card-hover-scale">
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-indigo-600 shadow-sm flex items-center gap-1">
                                <i class="fa-solid fa-star text-amber-400"></i> 4.7
                            </div>
                        </div>
                        <div class="flex flex-col flex-grow">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-poppins font-bold text-lg text-slate-800 truncate">Julian Ford</h3>
                                <i class="fa-solid fa-circle-check text-indigo-500 mt-1" title="Verified"></i>
                            </div>
                            <p class="text-sm text-slate-500 mb-3">Travel Vlogger</p>
                            <div class="flex flex-wrap gap-2 mb-5">
                                <span class="bg-red-50 text-red-600 text-xs px-2.5 py-1 rounded-md font-medium"><i class="fa-brands fa-youtube mr-1"></i> 2.1M</span>
                                <span class="bg-pink-50 text-pink-600 text-xs px-2.5 py-1 rounded-md font-medium"><i class="fa-brands fa-instagram mr-1"></i> 1.5M</span>
                            </div>
                            <a href="{{ route('website.profile') }}" class="w-full btn-outline py-2 rounded-xl font-medium text-sm text-center block mt-auto">View Profile</a>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md border border-slate-200 hover:border-indigo-100 transition-all duration-300 card-wrapper flex flex-col">
                        <div class="relative overflow-hidden rounded-xl mb-4 h-48">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80&w=400&h=400" alt="Anita Rose" class="w-full h-full object-cover card-hover-scale">
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-indigo-600 shadow-sm flex items-center gap-1">
                                <i class="fa-solid fa-star text-amber-400"></i> 4.9
                            </div>
                        </div>
                        <div class="flex flex-col flex-grow">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-poppins font-bold text-lg text-slate-800 truncate">Anita Rose</h3>
                                <i class="fa-solid fa-circle-check text-indigo-500 mt-1" title="Verified"></i>
                            </div>
                            <p class="text-sm text-slate-500 mb-3">Makeup Artist</p>
                            <div class="flex flex-wrap gap-2 mb-5">
                                <span class="bg-pink-50 text-pink-600 text-xs px-2.5 py-1 rounded-md font-medium"><i class="fa-brands fa-instagram mr-1"></i> 3.2M</span>
                                <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-md font-medium"><i class="fa-brands fa-tiktok mr-1"></i> 4.1M</span>
                            </div>
                            <a href="{{ route('website.profile') }}" class="w-full btn-outline py-2 rounded-xl font-medium text-sm text-center block mt-auto">View Profile</a>
                        </div>
                    </div>

                    <!-- Card 6 -->
                    <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md border border-slate-200 hover:border-indigo-100 transition-all duration-300 card-wrapper flex flex-col">
                        <div class="relative overflow-hidden rounded-xl mb-4 h-48">
                            <img src="https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?auto=format&fit=crop&q=80&w=400&h=400" alt="Tyler Webb" class="w-full h-full object-cover card-hover-scale">
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-indigo-600 shadow-sm flex items-center gap-1">
                                <i class="fa-solid fa-star text-amber-400"></i> 4.6
                            </div>
                        </div>
                        <div class="flex flex-col flex-grow">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-poppins font-bold text-lg text-slate-800 truncate">Tyler Webb</h3>
                                <i class="fa-solid fa-circle-check text-slate-300 mt-1" title="Unverified"></i>
                            </div>
                            <p class="text-sm text-slate-500 mb-3">Gamer & Streamer</p>
                            <div class="flex flex-wrap gap-2 mb-5">
                                <span class="bg-purple-50 text-purple-600 text-xs px-2.5 py-1 rounded-md font-medium"><i class="fa-brands fa-twitch mr-1"></i> 890K</span>
                                <span class="bg-red-50 text-red-600 text-xs px-2.5 py-1 rounded-md font-medium"><i class="fa-brands fa-youtube mr-1"></i> 1.2M</span>
                            </div>
                            <a href="{{ route('website.profile') }}" class="w-full btn-outline py-2 rounded-xl font-medium text-sm text-center block mt-auto">View Profile</a>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="mt-10 flex justify-center">
                    <nav class="flex items-center gap-2">
                        <button class="w-10 h-10 rounded-lg flex items-center justify-center border border-slate-200 text-slate-500 hover:bg-slate-50 hover:text-indigo-600 transition-colors bg-white">
                            <i class="fa-solid fa-chevron-left text-sm"></i>
                        </button>
                        <button class="w-10 h-10 rounded-lg flex items-center justify-center bg-indigo-600 text-white font-medium shadow-sm ring-2 ring-indigo-200 ring-offset-1">1</button>
                        <button class="w-10 h-10 rounded-lg flex items-center justify-center border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 font-medium transition-colors bg-white">2</button>
                        <button class="w-10 h-10 rounded-lg flex items-center justify-center border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 font-medium transition-colors bg-white">3</button>
                        <span class="text-slate-400 px-1">...</span>
                        <button class="w-10 h-10 rounded-lg flex items-center justify-center border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 font-medium transition-colors bg-white">8</button>
                        <button class="w-10 h-10 rounded-lg flex items-center justify-center border border-slate-200 text-slate-500 hover:bg-slate-50 hover:text-indigo-600 transition-colors bg-white">
                            <i class="fa-solid fa-chevron-right text-sm"></i>
                        </button>
                    </nav>
                </div>

            </div>
        </div>
    </div>
@endsection
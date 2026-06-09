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
                            @foreach($categories as $category)
                            <label class="flex items-center">
                                <input type="checkbox" name="categories[]" value="{{ $category->name }}" class="form-checkbox text-indigo-600 rounded border-slate-300 focus:ring-indigo-500 h-4 w-4" {{ request('category') == $category->name ? 'checked' : '' }}>
                                <span class="ml-3 text-sm text-slate-600">{{ $category->name }}</span>
                            </label>
                            @endforeach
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
                    @forelse($influencers as $inf)
                    <!-- Card -->
                    <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md border border-slate-200 hover:border-indigo-100 transition-all duration-300 card-wrapper flex flex-col">
                        <div class="relative overflow-hidden rounded-xl mb-4 h-48">
                            <img src="{{ $inf->image ? asset('storage/' . $inf->image) : 'https://ui-avatars.com/api/?name='.urlencode($inf->user->name) }}" alt="{{ $inf->user->name }}" class="w-full h-full object-cover card-hover-scale">
                            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-indigo-600 shadow-sm flex items-center gap-1">
                                <i class="fa-solid fa-star text-amber-400"></i> 4.9
                            </div>
                        </div>
                        <div class="flex flex-col flex-grow">
                            <div class="flex justify-between items-start mb-1">
                                <h3 class="font-poppins font-bold text-lg text-slate-800 truncate">{{ $inf->user->name }}</h3>
                                <i class="fa-solid fa-circle-check text-indigo-500 mt-1" title="Verified"></i>
                            </div>
                            <p class="text-sm text-slate-500 mb-3 capitalize">{{ $inf->category ?? 'General' }}</p>
                            <div class="flex flex-wrap gap-2 mb-5">
                                <span class="bg-indigo-50 text-indigo-600 text-xs px-2.5 py-1 rounded-md font-medium capitalize flex items-center gap-1">
                                    @php $platform = is_array($inf->platforms) ? $inf->platforms[0] : $inf->platforms; @endphp
                                    @if(strtolower($platform) == 'instagram') <i class="fa-brands fa-instagram"></i>
                                    @elseif(strtolower($platform) == 'youtube') <i class="fa-brands fa-youtube"></i>
                                    @else <i class="fa-solid fa-globe"></i> @endif
                                    {{ number_format($inf->followers) }}
                                </span>
                            </div>
                            <a href="{{ route('website.profile', ['id' => $inf->id]) }}" class="w-full btn-outline py-2 rounded-xl font-medium text-sm text-center block mt-auto">View Profile</a>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-12 text-center text-slate-500">
                        <i class="fa-solid fa-users-slash text-4xl mb-3 text-slate-300"></i>
                        <p class="text-lg">No creators found matching your criteria.</p>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($influencers->hasPages())
                <div class="mt-10 flex justify-center">
                    {{ $influencers->links() }}
                </div>
                @endif

            </div>
        </div>
    </div>
@endsection
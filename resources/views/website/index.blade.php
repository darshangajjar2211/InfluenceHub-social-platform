@extends('website.layouts.app')
@section('content')
<!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden bg-soft-gradient">
        <!-- Abstract Shapes -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-pink-300 mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-40 left-10 w-72 h-72 rounded-full bg-indigo-300 mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-1/2 w-80 h-80 rounded-full bg-purple-300 mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-4xl mx-auto">
                <span class="inline-block py-1 px-3 rounded-full bg-indigo-50 text-indigo-600 text-sm font-semibold tracking-wide mb-6 border border-indigo-100 shadow-sm">
                    🚀 #1 Influencer Marketplace
                </span>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-poppins font-bold text-slate-900 leading-tight mb-8">
                    Find the <span class="text-gradient">Perfect Influencer</span> for Your Brand
                </h1>
                <p class="text-lg md:text-xl text-slate-600 mb-10 max-w-2xl mx-auto leading-relaxed">
                    Connect with thousands of authenticated creators across Instagram, TikTok, and YouTube to elevate your marketing campaigns and skyrocket your sales.
                </p>
                
                <!-- Search Bar -->
                <div class="glass max-w-2xl mx-auto p-2 rounded-full shadow-lg flex items-center mb-10 transform hover:-translate-y-1 transition-transform duration-300">
                    <div class="pl-5 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <input type="text" placeholder="Search by niche, name, or platform..." class="w-full bg-transparent border-none focus:ring-0 text-slate-700 px-4 py-3 outline-none">
                    <button class="btn-primary px-6 py-3 rounded-full font-medium whitespace-nowrap shadow-md">
                        Search
                    </button>
                </div>

                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('website.influencers') }}" class="btn-primary px-8 py-3.5 rounded-full font-medium shadow-md text-lg">Explore Influencers</a>
                    <a href="{{ route('influencer.dashboard') }}" class="btn-outline px-8 py-3.5 rounded-full font-medium text-lg glass">Join as Influencer</a>
                </div>

                <div class="mt-12 flex items-center justify-center gap-8 opacity-70">
                    <div class="flex space-x-2 items-center"><i class="fa-brands fa-instagram text-2xl"></i><span class="font-medium hidden sm:block">Instagram</span></div>
                    <div class="flex space-x-2 items-center"><i class="fa-brands fa-tiktok text-2xl"></i><span class="font-medium hidden sm:block">TikTok</span></div>
                    <div class="flex space-x-2 items-center"><i class="fa-brands fa-youtube text-2xl"></i><span class="font-medium hidden sm:block">YouTube</span></div>
                    <div class="flex space-x-2 items-center"><i class="fa-brands fa-twitter text-2xl"></i><span class="font-medium hidden sm:block">Twitter</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-poppins font-bold text-slate-800 mb-4">Explore Top Categories</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">Discover creators in every niche to perfectly match your brand's unique voice and target audience.</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @foreach($categories as $category)
                <a href="{{ route('website.influencers') }}?category={{ $category->name }}" class="group hover-lift block">
                    <div class="{{ $category->bg_color }} rounded-2xl p-6 text-center h-full flex flex-col justify-center items-center transition-all duration-300 hover:shadow-md">
                        <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center {{ $category->text_color }} mb-4 shadow-sm transition-colors">
                            <i class="{{ $category->icon }} text-2xl"></i>
                        </div>
                        <h3 class="font-poppins font-semibold text-lg mb-1 text-slate-800">{{ $category->name }}</h3>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Influencers Section -->
    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-poppins font-bold text-slate-800 mb-4">Featured Influencers</h2>
                    <p class="text-slate-500">Top rated creators ready to collaborate with your brand.</p>
                </div>
                <a href="{{ route('website.influencers') }}" class="hidden md:flex text-indigo-600 font-medium items-center hover:text-indigo-800 transition-colors">
                    View All <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($featuredInfluencers as $inf)
                <!-- Card -->
                <div class="bg-white rounded-2xl p-5 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-slate-100 hover-lift card-wrapper flex flex-col">
                    <div class="relative overflow-hidden rounded-xl mb-4 h-56">
                        <img src="{{ $inf->image ? asset('storage/' . $inf->image) : 'https://ui-avatars.com/api/?name='.urlencode($inf->user->name) }}" alt="{{ $inf->user->name }}" class="w-full h-full object-cover card-hover-scale">
                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-indigo-600 flex items-center gap-1 shadow-sm">
                            <i class="fa-solid fa-star text-amber-400"></i> 4.9
                        </div>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="font-poppins font-bold text-lg text-slate-800 truncate">{{ $inf->user->name }}</h3>
                            <i class="fa-solid fa-circle-check text-indigo-500 mt-1" title="Verified"></i>
                        </div>
                        <p class="text-sm text-slate-500 mb-3 block capitalize">{{ $inf->category ?? 'Creator' }}</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            @php $platform = is_array($inf->platforms) ? $inf->platforms[0] : $inf->platforms; @endphp
                            <span class="bg-indigo-50 text-indigo-600 text-xs px-2.5 py-1 rounded-md font-medium flex items-center gap-1.5 capitalize">
                                @if(strtolower($platform) == 'instagram') <i class="fa-brands fa-instagram"></i>
                                @elseif(strtolower($platform) == 'youtube') <i class="fa-brands fa-youtube"></i>
                                @elseif(strtolower($platform) == 'tiktok') <i class="fa-brands fa-tiktok"></i>
                                @else <i class="fa-solid fa-globe"></i> @endif
                                {{ number_format($inf->followers) }}
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('website.profile', ['id' => $inf->id]) }}" class="w-full btn-outline py-2.5 rounded-xl font-medium text-sm text-center block mt-auto">View Profile</a>
                </div>
                @endforeach
            </div>
            
            <div class="mt-8 text-center md:hidden">
                <a href="{{ route('website.influencers') }}" class="btn-outline px-6 py-3 rounded-full font-medium inline-block w-full">View All Influencers</a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-20 bg-white relative overflow-hidden">
        <div class="absolute -right-20 top-20 w-64 h-64 bg-indigo-50 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>
        <div class="absolute -left-20 bottom-20 w-64 h-64 bg-pink-50 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-poppins font-bold text-slate-800 mb-4">Trusted by Leading Brands</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">See what our clients and creators have to say about their experience on InfluenceHub.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($testimonials as $testimonial)
                <!-- Testimonial -->
                <div class="glass p-8 rounded-2xl relative {{ $loop->iteration > 2 ? 'hidden lg:block' : '' }}">
                    <div class="absolute top-6 right-8 {{ $testimonial->quote_color ?? 'text-indigo-100' }} opacity-50 text-5xl font-serif">"</div>
                    <div class="flex items-center gap-4 mb-6">
                        @if($testimonial->avatar)
                            <img src="{{ asset('storage/' . $testimonial->avatar) }}" alt="{{ $testimonial->name }}" class="w-12 h-12 rounded-full object-cover">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($testimonial->name) }}&background=e0e7ff&color=4f46e5" alt="{{ $testimonial->name }}" class="w-12 h-12 rounded-full object-cover">
                        @endif
                        <div>
                            <h4 class="font-poppins font-bold text-slate-800 text-sm">{{ $testimonial->name }}</h4>
                            <p class="text-xs text-slate-500">{{ $testimonial->role }}</p>
                        </div>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed italic relative z-10">"{{ $testimonial->content }}"</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

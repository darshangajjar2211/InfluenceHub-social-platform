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
                <!-- Category 1 -->
                <a href="{{ route('website.influencers') }}" class="group hover-lift block">
                    <div class="bg-indigo-50 rounded-2xl p-6 text-center border border-indigo-100 h-full flex flex-col justify-center items-center transition-all duration-300 group-hover:bg-indigo-600 group-hover:text-white">
                        <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center text-indigo-500 mb-4 shadow-sm group-hover:text-indigo-600 transition-colors">
                            <i class="fa-solid fa-shirt text-2xl"></i>
                        </div>
                        <h3 class="font-poppins font-semibold text-lg mb-1 group-hover:text-white text-slate-800">Fashion</h3>
                        <p class="text-sm text-slate-500 group-hover:text-indigo-200">2.4k Creators</p>
                    </div>
                </a>
                <!-- Category 2 -->
                <a href="{{ route('website.influencers') }}" class="group hover-lift block">
                    <div class="bg-pink-50 rounded-2xl p-6 text-center border border-pink-100 h-full flex flex-col justify-center items-center transition-all duration-300 group-hover:bg-pink-500 group-hover:text-white">
                        <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center text-pink-500 mb-4 shadow-sm group-hover:text-pink-600 transition-colors">
                            <i class="fa-solid fa-laptop text-2xl"></i>
                        </div>
                        <h3 class="font-poppins font-semibold text-lg mb-1 group-hover:text-white text-slate-800">Tech</h3>
                        <p class="text-sm text-slate-500 group-hover:text-pink-200">1.8k Creators</p>
                    </div>
                </a>
                <!-- Category 3 -->
                <a href="{{ route('website.influencers') }}" class="group hover-lift block">
                    <div class="bg-emerald-50 rounded-2xl p-6 text-center border border-emerald-100 h-full flex flex-col justify-center items-center transition-all duration-300 group-hover:bg-emerald-500 group-hover:text-white">
                        <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center text-emerald-500 mb-4 shadow-sm group-hover:text-emerald-600 transition-colors">
                            <i class="fa-solid fa-dumbbell text-2xl"></i>
                        </div>
                        <h3 class="font-poppins font-semibold text-lg mb-1 group-hover:text-white text-slate-800">Fitness</h3>
                        <p class="text-sm text-slate-500 group-hover:text-emerald-200">3.1k Creators</p>
                    </div>
                </a>
                <!-- Category 4 -->
                <a href="{{ route('website.influencers') }}" class="group hover-lift block">
                    <div class="bg-purple-50 rounded-2xl p-6 text-center border border-purple-100 h-full flex flex-col justify-center items-center transition-all duration-300 group-hover:bg-purple-600 group-hover:text-white">
                        <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center text-purple-500 mb-4 shadow-sm group-hover:text-purple-600 transition-colors">
                            <i class="fa-solid fa-gamepad text-2xl"></i>
                        </div>
                        <h3 class="font-poppins font-semibold text-lg mb-1 group-hover:text-white text-slate-800">Gaming</h3>
                        <p class="text-sm text-slate-500 group-hover:text-purple-200">4.5k Creators</p>
                    </div>
                </a>
                <!-- Category 5 -->
                <a href="{{ route('website.influencers') }}" class="group hover-lift block hidden md:block">
                    <div class="bg-orange-50 rounded-2xl p-6 text-center border border-orange-100 h-full flex flex-col justify-center items-center transition-all duration-300 group-hover:bg-orange-500 group-hover:text-white">
                        <div class="w-16 h-16 rounded-full bg-white flex items-center justify-center text-orange-500 mb-4 shadow-sm group-hover:text-orange-500 transition-colors">
                            <i class="fa-solid fa-burger text-2xl"></i>
                        </div>
                        <h3 class="font-poppins font-semibold text-lg mb-1 group-hover:text-white text-slate-800">Food</h3>
                        <p class="text-sm text-slate-500 group-hover:text-orange-200">1.2k Creators</p>
                    </div>
                </a>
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
                <!-- Card 1 -->
                <div class="bg-white rounded-2xl p-5 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-slate-100 hover-lift card-wrapper flex flex-col">
                    <div class="relative overflow-hidden rounded-xl mb-4 h-56">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=400&h=400" alt="Elena Rodriguez" class="w-full h-full object-cover card-hover-scale">
                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-indigo-600 flex items-center gap-1 shadow-sm">
                            <i class="fa-solid fa-star text-amber-400"></i> 4.9
                        </div>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="font-poppins font-bold text-lg text-slate-800 truncate">Elena Rodriguez</h3>
                            <i class="fa-solid fa-circle-check text-indigo-500 mt-1" title="Verified"></i>
                        </div>
                        <p class="text-sm text-slate-500 mb-3 block">Fashion & Lifestyle</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-pink-50 text-pink-600 text-xs px-2.5 py-1 rounded-md font-medium flex items-center gap-1.5"><i class="fa-brands fa-instagram"></i> 1.2M</span>
                            <span class="bg-slate-100 text-slate-700 text-xs px-2.5 py-1 rounded-md font-medium flex items-center gap-1.5"><i class="fa-brands fa-tiktok"></i> 850K</span>
                        </div>
                    </div>
                    <a href="{{ route('website.profile') }}" class="w-full btn-outline py-2.5 rounded-xl font-medium text-sm text-center block mt-auto">View Profile</a>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-2xl p-5 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-slate-100 hover-lift card-wrapper flex flex-col">
                    <div class="relative overflow-hidden rounded-xl mb-4 h-56">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=400&h=400" alt="Marcus Chen" class="w-full h-full object-cover card-hover-scale">
                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-indigo-600 flex items-center gap-1 shadow-sm">
                            <i class="fa-solid fa-star text-amber-400"></i> 5.0
                        </div>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="font-poppins font-bold text-lg text-slate-800 truncate">Marcus Chen</h3>
                            <i class="fa-solid fa-circle-check text-indigo-500 mt-1" title="Verified"></i>
                        </div>
                        <p class="text-sm text-slate-500 mb-3 block">Tech Reviwer</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-red-50 text-red-600 text-xs px-2.5 py-1 rounded-md font-medium flex items-center gap-1.5"><i class="fa-brands fa-youtube"></i> 3.5M</span>
                            <span class="bg-slate-800 text-white text-xs px-2.5 py-1 rounded-md font-medium flex items-center gap-1.5"><i class="fa-brands fa-x-twitter"></i> 500K</span>
                        </div>
                    </div>
                    <a href="{{ route('website.profile') }}" class="w-full btn-outline py-2.5 rounded-xl font-medium text-sm text-center block mt-auto">View Profile</a>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-2xl p-5 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-slate-100 hover-lift card-wrapper flex flex-col">
                    <div class="relative overflow-hidden rounded-xl mb-4 h-56">
                        <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&q=80&w=400&h=400" alt="Sarah Jenkins" class="w-full h-full object-cover card-hover-scale">
                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-indigo-600 flex items-center gap-1 shadow-sm">
                            <i class="fa-solid fa-star text-amber-400"></i> 4.8
                        </div>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="font-poppins font-bold text-lg text-slate-800 truncate">Sarah Jenkins</h3>
                            <i class="fa-solid fa-circle-check text-indigo-500 mt-1" title="Verified"></i>
                        </div>
                        <p class="text-sm text-slate-500 mb-3 block">Health & Fitness</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-pink-50 text-pink-600 text-xs px-2.5 py-1 rounded-md font-medium flex items-center gap-1.5"><i class="fa-brands fa-instagram"></i> 890K</span>
                            <span class="bg-red-50 text-red-600 text-xs px-2.5 py-1 rounded-md font-medium flex items-center gap-1.5"><i class="fa-brands fa-youtube"></i> 1.1M</span>
                        </div>
                    </div>
                    <a href="{{ route('website.profile') }}" class="w-full btn-outline py-2.5 rounded-xl font-medium text-sm text-center block mt-auto">View Profile</a>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-2xl p-5 shadow-[0_4px_20px_-4px_rgba(0,0,0,0.05)] border border-slate-100 hover-lift card-wrapper flex flex-col">
                    <div class="relative overflow-hidden rounded-xl mb-4 h-56">
                        <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&q=80&w=400&h=400" alt="Julian Ford" class="w-full h-full object-cover card-hover-scale">
                        <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold text-indigo-600 flex items-center gap-1 shadow-sm">
                            <i class="fa-solid fa-star text-amber-400"></i> 4.7
                        </div>
                    </div>
                    <div class="flex-grow">
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="font-poppins font-bold text-lg text-slate-800 truncate">Julian Ford</h3>
                            <i class="fa-solid fa-circle-check text-indigo-500 mt-1" title="Verified"></i>
                        </div>
                        <p class="text-sm text-slate-500 mb-3 block">Travel Vlogger</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-red-50 text-red-600 text-xs px-2.5 py-1 rounded-md font-medium flex items-center gap-1.5"><i class="fa-brands fa-youtube"></i> 2.1M</span>
                            <span class="bg-pink-50 text-pink-600 text-xs px-2.5 py-1 rounded-md font-medium flex items-center gap-1.5"><i class="fa-brands fa-instagram"></i> 1.5M</span>
                        </div>
                    </div>
                    <a href="{{ route('website.profile') }}" class="w-full btn-outline py-2.5 rounded-xl font-medium text-sm text-center block mt-auto">View Profile</a>
                </div>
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
                <!-- Testimonial 1 -->
                <div class="glass p-8 rounded-2xl relative">
                    <div class="absolute top-6 right-8 text-indigo-100 opacity-50 text-5xl font-serif">"</div>
                    <div class="flex items-center gap-4 mb-6">
                        <img src="https://ui-avatars.com/api/?name=Michael+Scott&background=e0e7ff&color=4f46e5" alt="Avatar" class="w-12 h-12 rounded-full">
                        <div>
                            <h4 class="font-poppins font-bold text-slate-800 text-sm">Michael Scott</h4>
                            <p class="text-xs text-slate-500">Marketing VP, TechCorp</p>
                        </div>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed italic relative z-10">"We found incredible tech reviewers for our product launch in days instead of months. The campaign ROI was astounding. Highly recommend InfluenceHub!"</p>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="glass p-8 rounded-2xl relative">
                    <div class="absolute top-6 right-8 text-pink-100 opacity-50 text-5xl font-serif">"</div>
                    <div class="flex items-center gap-4 mb-6">
                        <img src="https://ui-avatars.com/api/?name=Jessica+Alba&background=fce7f3&color=db2777" alt="Avatar" class="w-12 h-12 rounded-full">
                        <div>
                            <h4 class="font-poppins font-bold text-slate-800 text-sm">Jessica Alba</h4>
                            <p class="text-xs text-slate-500">Beauty Brand Owner</p>
                        </div>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed italic relative z-10">"The platform's verification ensures we only work with creators who have genuine engagement. It's completely transformed our influencer strategy."</p>
                </div>

                <!-- Testimonial 3 -->
                <div class="glass p-8 rounded-2xl relative hidden lg:block">
                    <div class="absolute top-6 right-8 text-emerald-100 opacity-50 text-5xl font-serif">"</div>
                    <div class="flex items-center gap-4 mb-6">
                        <img src="https://ui-avatars.com/api/?name=David+Kim&background=d1fae5&color=059669" alt="Avatar" class="w-12 h-12 rounded-full">
                        <div>
                            <h4 class="font-poppins font-bold text-slate-800 text-sm">David Kim</h4>
                            <p class="text-xs text-slate-500">Fitness Creator (1M+ Followers)</p>
                        </div>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed italic relative z-10">"As a creator, InfluenceHub makes managing brand deals effortless. The payments are secure, and I've connected with amazing brands I love."</p>
                </div>
            </div>
        </div>
    </section>
@endsection

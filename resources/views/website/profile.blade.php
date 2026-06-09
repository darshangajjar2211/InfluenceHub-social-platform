@extends('website.layouts.app')
@section('title', 'InfluenceHub - Profile')

@section('content')
@php
    $user = auth()->user();
    if (!$user) {
        $user = new \App\Models\User(['name' => 'Guest', 'role' => 'guest']);
    }
    
    $isBrand = $user->role === 'brand';
    $isInfluencer = $user->role === 'influencer';
    $isAdmin = $user->role === 'admin';
    
    $avatar = 'https://ui-avatars.com/api/?name='.urlencode($user->name);
    $displayName = $user->name;
    $subtitle = ucfirst($user->role);
    $bio = 'Welcome to my profile.';
    $stats = [];
    
    if ($isBrand && $user->brand) {
        $brand = $user->brand;
        $avatar = $brand->logo ? asset('storage/' . $brand->logo) : 'https://ui-avatars.com/api/?name='.urlencode($brand->company_name ?? $user->name).'&color=4f46e5&background=e0e7ff';
        $displayName = $brand->company_name ?? $user->name;
        $subtitle = 'Brand' . ($brand->website ? ' • ' . $brand->website : '');
        $bio = $brand->description ?? "Welcome to our brand profile on InfluenceHub.";
    } elseif ($isInfluencer && $user->influencer) {
        $inf = $user->influencer;
        $avatar = $inf->image ? asset('storage/' . $inf->image) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&color=ec4899&background=fce7f3';
        $displayName = $user->name;
        $subtitle = ucfirst($inf->category ?? 'Content') . ' Creator on ' . ucfirst($inf->platform ?? 'Multiple Platforms');
        if ($inf->location) {
            $subtitle .= ' • ' . $inf->location;
        }
        $bio = $inf->bio ?? "Hi! I'm a dedicated content creator on InfluenceHub.";
    }
@endphp

<!-- Profile Context -->
    <div class="pb-16 relative">
        <!-- Banner Container -->
        <div class="w-full h-80 relative">
            <img src="{{ $isBrand ? 'https://images.unsplash.com/photo-1557804506-669a67965ba0?q=80&w=2000&auto=format&fit=crop' : 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2000&auto=format&fit=crop' }}" alt="Profile Banner" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative -mt-32 z-10">
            <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-lg border border-slate-100">
                
                <div class="flex flex-col md:flex-row gap-8 items-start relative">
                    <!-- Profile Picture -->
                    <div class="flex-shrink-0 relative -mt-20 mx-auto md:mx-0">
                        <img src="{{ $avatar }}" alt="{{ $displayName }}" class="w-40 h-40 rounded-2xl object-cover border-4 border-white shadow-md bg-white">
                        <div class="absolute bottom-2 right-2 bg-indigo-500 text-white p-1.5 rounded-full ring-2 ring-white">
                            <i class="fa-solid fa-check-circle text-sm"></i>
                        </div>
                    </div>

                    <!-- Header Info -->
                    <div class="flex-grow text-center md:text-left pt-2">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4">
                            <div>
                                <h1 class="text-3xl sm:text-4xl font-poppins font-bold text-slate-800 flex items-center justify-center md:justify-start gap-2">
                                    {{ $displayName }}
                                </h1>
                                <p class="text-lg text-slate-500 mt-1">{{ $subtitle }}</p>
                                
                                <div class="flex flex-wrap items-center justify-center md:justify-start gap-3 mt-4">
                                    @if($isInfluencer)
                                        <div class="flex items-center gap-1 bg-amber-50 px-3 py-1 rounded-full text-amber-700 font-medium text-sm">
                                            <i class="fa-solid fa-star text-amber-500"></i> 4.9 (124 reviews)
                                        </div>
                                        <div class="flex items-center gap-1 bg-emerald-50 px-3 py-1 rounded-full text-emerald-700 font-medium text-sm">
                                            <i class="fa-solid fa-bolt text-emerald-500"></i> Very Responsive
                                        </div>
                                    @elseif($isBrand)
                                        <div class="flex items-center gap-1 bg-indigo-50 px-3 py-1 rounded-full text-indigo-700 font-medium text-sm">
                                            <i class="fa-solid fa-building text-indigo-500"></i> Verified Brand
                                        </div>
                                    @endif
                                    <span class="text-slate-400 text-sm">Joined {{ $user->created_at ? $user->created_at->format('Y') : 'Recently' }}</span>
                                </div>
                            </div>
                            
                            <div class="flex flex-col gap-3 min-w-[200px]">
                                <button class="btn-primary w-full py-3.5 rounded-xl font-medium shadow-md flex justify-center items-center gap-2 text-lg">
                                    <i class="fa-regular fa-paper-plane"></i> Contact
                                </button>
                                <button class="btn-outline w-full py-3 rounded-xl font-medium flex justify-center items-center gap-2">
                                    <i class="fa-regular fa-heart"></i> Save Profile
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="border-slate-200 my-10">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    
                    <!-- Left Column: About & Portfolio -->
                    <div class="lg:col-span-2 space-y-10">
                        <!-- Bio -->
                        <section>
                            <h2 class="text-2xl font-poppins font-bold text-slate-800 mb-4">About</h2>
                            <div class="prose max-w-none text-slate-600 leading-relaxed">
                                <p>{{ $bio }}</p>
                            </div>
                            
                            @if($isInfluencer && isset($user->influencer->category))
                            <div class="mt-6">
                                <h3 class="font-semibold text-slate-700 mb-3 text-sm uppercase tracking-wide">Niches / Tags</h3>
                                <div class="flex flex-wrap gap-2">
                                    <span class="bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg text-sm font-medium">#{{ ucfirst($user->influencer->category) }}</span>
                                    <span class="bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg text-sm font-medium">#Creator</span>
                                    <span class="bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg text-sm font-medium">#{{ ucfirst($user->influencer->platform ?? 'Social') }}</span>
                                </div>
                            </div>
                            @endif
                        </section>

                        @if($isInfluencer)
                        <!-- Recent Content -->
                        <section>
                            <h2 class="text-2xl font-poppins font-bold text-slate-800 mb-4">Recent Collaborations</h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <div class="relative group rounded-xl overflow-hidden cursor-pointer h-48">
                                    <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&q=80&w=400&h=400" alt="Portfolio" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <i class="fa-brands fa-instagram text-white text-3xl"></i>
                                    </div>
                                </div>
                                <div class="relative group rounded-xl overflow-hidden cursor-pointer h-48">
                                    <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&q=80&w=400&h=400" alt="Portfolio" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <i class="fa-brands fa-tiktok text-white text-3xl"></i>
                                    </div>
                                </div>
                                <div class="relative group rounded-xl overflow-hidden cursor-pointer h-48 hidden md:block">
                                    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&q=80&w=400&h=400" alt="Portfolio" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <i class="fa-brands fa-instagram text-white text-3xl"></i>
                                    </div>
                                </div>
                            </div>
                        </section>
                        @elseif($isBrand)
                        <!-- Active Campaigns -->
                        <section>
                            <h2 class="text-2xl font-poppins font-bold text-slate-800 mb-4">Latest Campaigns</h2>
                            <div class="bg-indigo-50 rounded-xl p-6 border border-indigo-100 text-center">
                                <i class="fa-solid fa-bullhorn text-4xl text-indigo-300 mb-3"></i>
                                <h3 class="text-lg font-semibold text-indigo-900">Campaigns are active</h3>
                                <p class="text-slate-600 mt-2">This brand is currently looking for creators in multiple segments. Connect to see collaboration opportunities.</p>
                            </div>
                        </section>
                        @endif
                    </div>

                    <!-- Right Column: Stats & Packages -->
                    <div class="space-y-6">
                        @if($isInfluencer)
                        <!-- Stats Card -->
                        <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                            <h3 class="font-poppins font-bold text-slate-800 mb-6 flex items-center gap-2">
                                <i class="fa-solid fa-chart-pie text-indigo-500"></i> Audience Stats
                            </h3>
                            
                            <div class="space-y-5">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600"><i class="fa-solid fa-hashtag text-lg"></i></div>
                                        <div>
                                            <p class="font-semibold text-slate-800 text-sm">Main Platform</p>
                                            <p class="text-xs text-slate-500">{{ isset($user->influencer) && $user->influencer->username ? '@'.$user->influencer->username : '@creator' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-slate-800">{{ isset($user->influencer) && $user->influencer->followers ? number_format($user->influencer->followers) : '0' }}</p>
                                        <p class="text-xs text-emerald-600 font-medium">Followers</p>
                                    </div>
                                </div>
                                @if(isset($user->influencer) && $user->influencer->tiktok_link)
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center text-slate-800"><i class="fa-brands fa-tiktok text-lg"></i></div>
                                        <div>
                                            <p class="font-semibold text-slate-800 text-sm">TikTok</p>
                                            <a href="{{ str_starts_with($user->influencer->tiktok_link, 'http') ? $user->influencer->tiktok_link : 'https://'.$user->influencer->tiktok_link }}" target="_blank" class="text-xs text-indigo-500 hover:underline">View Profile</a>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                @if(isset($user->influencer) && $user->influencer->youtube_link)
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600"><i class="fa-brands fa-youtube text-lg"></i></div>
                                        <div>
                                            <p class="font-semibold text-slate-800 text-sm">YouTube</p>
                                            <a href="{{ str_starts_with($user->influencer->youtube_link, 'http') ? $user->influencer->youtube_link : 'https://'.$user->influencer->youtube_link }}" target="_blank" class="text-xs text-indigo-500 hover:underline">View Channel</a>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Packages -->
                        <div class="bg-white rounded-2xl border border-indigo-100 overflow-hidden shadow-sm">
                            <div class="bg-indigo-50 p-4 border-b border-indigo-100 flex items-center justify-between">
                                <h3 class="font-poppins font-bold text-indigo-900 text-lg">Collaboration</h3>
                                <span class="font-bold text-indigo-600 text-xl">{{ isset($user->influencer) && $user->influencer->package_price ? '₹'.number_format($user->influencer->package_price) : 'Open' }}</span>
                            </div>
                            <div class="p-5">
                                <p class="text-sm text-slate-600 mb-4">Open to brand collaborations, product reviews, and dedicated social media posts.</p>
                                <button class="w-full btn-outline py-2.5 rounded-xl font-medium text-sm">Request Rates</button>
                            </div>
                        </div>
                        @elseif($isBrand)
                        <!-- Brand Info -->
                        <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200">
                            <h3 class="font-poppins font-bold text-slate-800 mb-6 flex items-center gap-2">
                                <i class="fa-solid fa-circle-info text-indigo-500"></i> Company Info
                            </h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <p class="text-xs text-slate-500 font-medium">Company Name</p>
                                    <p class="font-semibold text-slate-800">{{ $brand->company_name ?? $user->name }}</p>
                                </div>
                                @if(isset($brand) && $brand->website)
                                <div>
                                    <p class="text-xs text-slate-500 font-medium">Website</p>
                                    <a href="{{ str_starts_with($brand->website, 'http') ? $brand->website : 'https://'.$brand->website }}" target="_blank" class="font-semibold text-indigo-600 hover:underline">{{ $brand->website }}</a>
                                </div>
                                @endif
                                <div>
                                    <p class="text-xs text-slate-500 font-medium">Industry</p>
                                    <p class="font-semibold text-slate-800">{{ $brand->industry ?? 'Not specified' }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Edit Profile Form -->
                        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm mt-8">
                            <h3 class="font-poppins font-bold text-slate-800 mb-6 flex items-center gap-2">
                                <i class="fa-solid fa-user-pen text-indigo-500"></i> Edit Profile
                            </h3>

                            @if(session('success'))
                                <div class="bg-emerald-50 text-emerald-600 p-3 rounded-lg mb-4 text-sm font-medium">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <form action="{{ route('website.profile.update') }}" method="POST" class="space-y-4">
                                @csrf
                                
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm">
                                </div>

                                @if($isBrand)
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Company Name</label>
                                    <input type="text" name="company_name" value="{{ old('company_name', $user->brand->company_name ?? '') }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Industry</label>
                                    <input type="text" name="industry" value="{{ old('industry', $user->brand->industry ?? '') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Website URL</label>
                                    <input type="url" name="website" value="{{ old('website', $user->brand->website ?? '') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
                                    <textarea name="description" rows="3" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm">{{ old('description', $user->brand->description ?? '') }}</textarea>
                                </div>
                                @elseif($isInfluencer)
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Category / Niche</label>
                                    <input type="text" name="category" value="{{ old('category', $user->influencer->category ?? '') }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" placeholder="e.g. Fashion, Tech">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Followers Count</label>
                                    <input type="number" name="followers" value="{{ old('followers', $user->influencer->followers ?? 0) }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Platform</label>
                                    <select name="platform" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm">
                                        @php $currentPlatform = $user->influencer->platform ?? ''; @endphp
                                        <option value="Instagram" {{ strtolower($currentPlatform) == 'instagram' ? 'selected' : '' }}>Instagram</option>
                                        <option value="YouTube" {{ strtolower($currentPlatform) == 'youtube' ? 'selected' : '' }}>YouTube</option>
                                        <option value="TikTok" {{ strtolower($currentPlatform) == 'tiktok' ? 'selected' : '' }}>TikTok</option>
                                        <option value="Twitter" {{ strtolower($currentPlatform) == 'twitter' ? 'selected' : '' }}>Twitter (X)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Bio</label>
                                    <textarea name="bio" rows="3" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm">{{ old('bio', $user->influencer->bio ?? '') }}</textarea>
                                </div>
                                @endif

                                <div class="pt-2">
                                    <label class="block text-sm font-medium text-slate-700 mb-1">New Password (optional)</label>
                                    <input type="password" name="password" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm" placeholder="Leave blank to keep current">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-700 mb-1">Confirm New Password</label>
                                    <input type="password" name="password_confirmation" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none text-sm">
                                </div>

                                <button type="submit" class="w-full btn-primary py-2.5 rounded-lg text-sm font-semibold mt-4">Save Changes</button>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
<!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 pt-16 pb-8 text-slate-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <a href="{{ route('website.home') }}" class="font-poppins font-bold text-2xl tracking-tight flex items-center gap-2 mb-4 text-white">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-indigo-500 to-pink-500 flex items-center justify-center text-white">
                            <i class="fa-solid fa-bolt text-sm"></i>
                        </div>
                        InfluenceHub
                    </a>
                    <p class="text-slate-400 text-sm mb-6 leading-relaxed">
                        Connecting elite brands with world-class creators for impactful marketing campaigns.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-indigo-500 hover:text-white transition-colors"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-pink-500 hover:text-white transition-colors"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-colors"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-white font-poppins font-semibold mb-4">For Brands</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('website.influencers') }}" class="hover:text-white transition-colors">Find Creators</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Post Campaign</a></li>
                        <li><a href="{{ route('brand.dashboard') }}" class="hover:text-white transition-colors">Brand Dashboard</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Pricing</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-poppins font-semibold mb-4">For Creators</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-white transition-colors">Join as Creator</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Find Campaigns</a></li>
                        <li><a href="{{ route('influencer.dashboard') }}" class="hover:text-white transition-colors">Creator Dashboard</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Creator Guidelines</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-poppins font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-white transition-colors">About Us</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Careers</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Blog</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-slate-500">
                <p>&copy; 2026 InfluenceHub. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Navbar blur on scroll
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 20) {
                nav.classList.add('shadow-sm');
                nav.classList.replace('bg-white/85', 'bg-white/95');
            } else {
                nav.classList.remove('shadow-sm');
                nav.classList.replace('bg-white/95', 'bg-white/85');
            }
        });
    </script>

@endsection

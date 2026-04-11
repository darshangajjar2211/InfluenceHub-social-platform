@extends('website.layouts.app')
@section('title', 'InfluenceHub - Find Campaigns')
@section('content')
<main class="pt-28 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
            <div>
                <h1 class="text-3xl font-poppins font-bold text-slate-900 mb-2">Open Campaigns</h1>
                <p class="text-slate-600">Discover and apply to sponsorships that fit your audience.</p>
            </div>
            
            <div class="flex items-center gap-3">
                <input type="text" placeholder="Search brands..." class="px-4 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none w-64 shadow-sm">
                <button class="bg-slate-900 text-white px-5 py-2.5 rounded-xl font-medium hover:bg-slate-800 transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Campaign 1 -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl bg-slate-100 flex items-center justify-center text-2xl overflow-hidden">
                            <i class="fa-solid fa-headphones text-slate-400"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-slate-900 group-hover:text-indigo-600 transition-colors">AudioTech Pro Launch</h3>
                            <p class="text-sm text-slate-500">by SoundWave Inc.</p>
                        </div>
                    </div>
                    <span class="bg-emerald-50 text-emerald-600 font-bold px-3 py-1 rounded-lg text-sm">₹8,000 - ₹12,000</span>
                </div>
                <p class="text-slate-600 text-sm mb-6 leading-relaxed">We are launching our new noise-cancelling headphones and looking for tech reviewers on YouTube to do dedicated 3-minute integration sections.</p>
                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                    <div class="flex gap-2 text-xs font-medium">
                        <span class="bg-red-50 text-red-600 px-2.5 py-1 rounded-md flex items-center gap-1"><i class="fa-brands fa-youtube"></i> YouTube</span>
                        <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md">Tech & Gadgets</span>
                    </div>
                    <button class="text-indigo-600 text-sm font-semibold hover:text-indigo-800">Apply Now <i class="fa-solid fa-arrow-right ml-1"></i></button>
                </div>
            </div>

            <!-- Campaign 2 -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl bg-slate-100 flex items-center justify-center text-2xl overflow-hidden">
                            <i class="fa-solid fa-bottle-water text-slate-400"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-slate-900 group-hover:text-indigo-600 transition-colors">Summer Hydration Push</h3>
                            <p class="text-sm text-slate-500">by AquaBurst</p>
                        </div>
                    </div>
                    <span class="bg-emerald-50 text-emerald-600 font-bold px-3 py-1 rounded-lg text-sm">₹3,000 + Free Product</span>
                </div>
                <p class="text-slate-600 text-sm mb-6 leading-relaxed">Looking for fitness and lifestyle creators to feature our new eco-friendly water bottles in their daily workout routines.</p>
                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                    <div class="flex gap-2 text-xs font-medium">
                        <span class="bg-pink-50 text-pink-600 px-2.5 py-1 rounded-md flex items-center gap-1"><i class="fa-brands fa-instagram"></i> Instagram</span>
                        <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md flex items-center gap-1"><i class="fa-brands fa-tiktok"></i> TikTok</span>
                    </div>
                    <button class="text-indigo-600 text-sm font-semibold hover:text-indigo-800">Apply Now <i class="fa-solid fa-arrow-right ml-1"></i></button>
                </div>
            </div>

            <!-- Campaign 3 -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl bg-slate-100 flex items-center justify-center text-2xl overflow-hidden">
                            <i class="fa-solid fa-gamepad text-slate-400"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-slate-900 group-hover:text-indigo-600 transition-colors">RPG Mobile Game Promo</h3>
                            <p class="text-sm text-slate-500">by EpicStudios</p>
                        </div>
                    </div>
                    <span class="bg-emerald-50 text-emerald-600 font-bold px-3 py-1 rounded-lg text-sm">₹1,500 / hr</span>
                </div>
                <p class="text-slate-600 text-sm mb-6 leading-relaxed">Seeking Twitch streamers with 500+ average viewers to play our new mobile RPG for a 2-hour sponsored bounty stream.</p>
                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                    <div class="flex gap-2 text-xs font-medium">
                        <span class="bg-purple-50 text-purple-600 px-2.5 py-1 rounded-md flex items-center gap-1"><i class="fa-brands fa-twitch"></i> Twitch</span>
                        <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md">Gaming</span>
                    </div>
                    <button class="text-indigo-600 text-sm font-semibold hover:text-indigo-800">Apply Now <i class="fa-solid fa-arrow-right ml-1"></i></button>
                </div>
            </div>
            
            <!-- Campaign 4 -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl bg-slate-100 flex items-center justify-center text-2xl overflow-hidden">
                            <i class="fa-solid fa-shirt text-slate-400"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-slate-900 group-hover:text-indigo-600 transition-colors">Spring Collection Haul</h3>
                            <p class="text-sm text-slate-500">by UrbanThread</p>
                        </div>
                    </div>
                    <span class="bg-emerald-50 text-emerald-600 font-bold px-3 py-1 rounded-lg text-sm">Gifted Campaign</span>
                </div>
                <p class="text-slate-600 text-sm mb-6 leading-relaxed">We will send you a ₹3,000 gift card to our store. We just ask for a 60-second TikTok showing off your spring try-on haul!</p>
                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                    <div class="flex gap-2 text-xs font-medium">
                        <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md flex items-center gap-1"><i class="fa-brands fa-tiktok"></i> TikTok</span>
                        <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md">Fashion</span>
                    </div>
                    <button class="text-indigo-600 text-sm font-semibold hover:text-indigo-800">Apply Now <i class="fa-solid fa-arrow-right ml-1"></i></button>
                </div>
            </div>

        </div>

        <div class="mt-12 text-center">
            <button class="btn-outline px-8 py-3 rounded-xl font-medium text-slate-700 hover:bg-slate-100 transition-colors">Load More Campaigns</button>
        </div>

    </div>
</main>
@endsection

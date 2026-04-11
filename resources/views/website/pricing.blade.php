@extends('website.layouts.app')
@section('title', 'InfluenceHub - Pricing for Brands')
@section('content')
<main class="pt-28 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="bg-indigo-100 text-indigo-700 text-sm font-semibold px-4 py-1.5 rounded-full inline-block mb-4">Pricing</span>
            <h1 class="text-4xl md:text-5xl font-poppins font-bold text-slate-900 mb-6">Simple, transparent pricing</h1>
            <p class="text-xl text-slate-600">No hidden fees, no surprise charges. Pay only for successful collaborations.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            
            <!-- Tier 1 -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm hover:shadow-xl transition-shadow relative">
                <h3 class="text-xl font-bold mb-2">Starter</h3>
                <p class="text-slate-500 mb-6 text-sm">Perfect for small businesses doing occasional collaborations.</p>
                <div class="mb-6">
                    <span class="text-4xl font-bold font-poppins text-slate-900">₹0</span>
                    <span class="text-slate-500">/mo</span>
                </div>
                <ul class="space-y-4 mb-8 text-sm text-slate-600">
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-500"></i> Free campaign posting</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-500"></i> Up to 5 active campaigns</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-500"></i> Standard creator search</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-500"></i> 10% platform fee per payout</li>
                </ul>
                <a href="{{ route('register') }}" class="w-full block text-center py-3 rounded-xl border-2 border-slate-200 font-semibold text-slate-700 hover:border-indigo-600 hover:text-indigo-600 transition-colors">Get Started Free</a>
            </div>

            <!-- Tier 2 -->
            <div class="bg-slate-900 rounded-3xl p-8 border border-slate-800 shadow-2xl relative transform md:-translate-y-4">
                <div class="absolute top-0 inset-x-0 mx-auto -translate-y-1/2 w-max bg-gradient-to-r from-pink-500 to-indigo-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Most Popular</div>
                <h3 class="text-xl font-bold mb-2 text-white">Pro Brand</h3>
                <p class="text-slate-400 mb-6 text-sm">Everything you need to scale your influencer marketing.</p>
                <div class="mb-6">
                    <span class="text-4xl font-bold font-poppins text-white">₹1,499</span>
                    <span class="text-slate-400">/mo</span>
                </div>
                <ul class="space-y-4 mb-8 text-sm text-slate-300">
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-pink-500"></i> Unlimited active campaigns</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-pink-500"></i> Advanced creator search & filters</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-pink-500"></i> Automated payout escrow</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-pink-500"></i> 5% platform fee per payout</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-pink-500"></i> Priority email support</li>
                </ul>
                <a href="{{ route('register') }}" class="w-full block text-center py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-pink-500 font-semibold text-white shadow-lg hover:shadow-indigo-500/30 transition-shadow">Start 14-Day Trial</a>
            </div>

            <!-- Tier 3 -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm hover:shadow-xl transition-shadow relative">
                <h3 class="text-xl font-bold mb-2">Agency/Enterprise</h3>
                <p class="text-slate-500 mb-6 text-sm">For large teams managing high-volume campaigns.</p>
                <div class="mb-6">
                    <span class="text-4xl font-bold font-poppins text-slate-900">₹4,999</span>
                    <span class="text-slate-500">/mo</span>
                </div>
                <ul class="space-y-4 mb-8 text-sm text-slate-600">
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-500"></i> Multiple team members</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-500"></i> White-label reporting</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-500"></i> Dedicated account manager</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-500"></i> 2% platform fee per payout</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-500"></i> API Access</li>
                </ul>
                <a href="{{ route('website.contact') }}" class="w-full block text-center py-3 rounded-xl border-2 border-slate-200 font-semibold text-slate-700 hover:border-indigo-600 hover:text-indigo-600 transition-colors">Contact Sales</a>
            </div>

        </div>
    </div>
</main>
@endsection

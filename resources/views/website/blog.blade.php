@extends('website.layouts.app')
@section('title', 'InfluenceHub - Blog')
@section('content')
<main class="pt-28 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-4xl md:text-5xl font-poppins font-bold text-slate-900 mb-6">InfluenceHub Insights</h1>
            <p class="text-xl text-slate-600">The latest news, tips, and strategies for succeeding in the creator economy.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Article 1 -->
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition-shadow group flex flex-col">
                <div class="aspect-video bg-slate-100 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=800&q=80" alt="Social Media" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur text-indigo-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Creators</div>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <p class="text-slate-400 text-sm mb-3">March 28, 2026</p>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-indigo-600 transition-colors">How to negotiate your first major brand deal</h3>
                    <p class="text-slate-600 mb-6 flex-grow">A step-by-step guide on establishing your rates, talking to brands, and signing contracts that protect your interests.</p>
                    <a href="#" class="text-indigo-600 font-semibold hover:text-indigo-700 flex items-center gap-2 mt-auto">
                        Read Story <i class="fa-solid fa-arrow-right text-sm"></i>
                    </a>
                </div>
            </article>

            <!-- Article 2 -->
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition-shadow group flex flex-col">
                <div class="aspect-video bg-slate-100 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&q=80" alt="Analytics" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur text-pink-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Brands</div>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <p class="text-slate-400 text-sm mb-3">March 24, 2026</p>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-pink-600 transition-colors">Tracking ROI: The metrics that actually matter</h3>
                    <p class="text-slate-600 mb-6 flex-grow">Forget vanity metrics. Here is how modern marketing teams evaluate the true performance of an influencer campaign.</p>
                    <a href="#" class="text-pink-600 font-semibold hover:text-pink-700 flex items-center gap-2 mt-auto">
                        Read Story <i class="fa-solid fa-arrow-right text-sm"></i>
                    </a>
                </div>
            </article>

            <!-- Article 3 -->
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition-shadow group flex flex-col">
                <div class="aspect-video bg-slate-100 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1616469829581-73993eb86b02?w=800&q=80" alt="Platform News" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur text-emerald-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Product</div>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <p class="text-slate-400 text-sm mb-3">March 15, 2026</p>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-emerald-600 transition-colors">Introducing Automated Escrow Payouts</h3>
                    <p class="text-slate-600 mb-6 flex-grow">Say goodbye to chasing invoices. Our new escrow system ensures creators get paid instantly when a campaign is approved.</p>
                    <a href="#" class="text-emerald-600 font-semibold hover:text-emerald-700 flex items-center gap-2 mt-auto">
                        Read Story <i class="fa-solid fa-arrow-right text-sm"></i>
                    </a>
                </div>
            </article>

        </div>
        
        <div class="mt-16 text-center">
            <button class="btn-outline px-8 py-3 rounded-xl font-medium text-slate-700 hover:bg-slate-100 transition-colors">Load More Articles</button>
        </div>

    </div>
</main>
@endsection

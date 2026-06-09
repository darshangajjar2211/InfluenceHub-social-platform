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
            @forelse($campaigns as $camp)
            <!-- Campaign -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition-shadow group flex flex-col">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-4">
                        @php
                            $initial = substr($camp->brand->company_name ?? 'B', 0, 1);
                        @endphp
                        <div class="w-14 h-14 rounded-xl bg-slate-100 flex items-center justify-center text-2xl font-bold uppercase text-slate-500 overflow-hidden">
                            {{ $initial }}
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $camp->title }}</h3>
                            <p class="text-sm text-slate-500">by {{ $camp->brand->company_name ?? 'Unknown' }}</p>
                        </div>
                    </div>
                    <span class="bg-emerald-50 text-emerald-600 font-bold px-3 py-1 rounded-lg text-sm whitespace-nowrap">₹{{ number_format($camp->budget) }}</span>
                </div>
                <p class="text-slate-600 text-sm mb-6 leading-relaxed flex-grow">{{ Str::limit($camp->description, 150) }}</p>
                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                    <div class="flex gap-2 text-xs font-medium">
                        <span class="bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-md flex items-center gap-1">{{ $camp->platform }}</span>
                    </div>
                    <form action="#" method="POST">
                        @csrf
                        <button type="button" class="text-indigo-600 text-sm font-semibold hover:text-indigo-800 focus:outline-none">Apply Now <i class="fa-solid fa-arrow-right ml-1"></i></button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-full py-12 text-center text-slate-500">
                <i class="fa-solid fa-bullhorn text-4xl mb-3 text-slate-300"></i>
                <p class="text-lg">No active campaigns available.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-12 flex justify-center">
            {{ $campaigns->links() }}
        </div>

        <div class="mt-12 text-center">
            <button class="btn-outline px-8 py-3 rounded-xl font-medium text-slate-700 hover:bg-slate-100 transition-colors">Load More Campaigns</button>
        </div>

    </div>
</main>
@endsection

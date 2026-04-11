@extends('website.layouts.app')
@section('title', 'InfluenceHub - About Us')
@section('content')
<main class="pt-24 pb-16 bg-slate-50 min-h-screen">
    <!-- Hero Section -->
    <div class="bg-indigo-600 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-4xl md:text-5xl font-poppins font-bold mb-6">About InfluenceHub</h1>
            <p class="text-xl text-indigo-100 max-w-2xl mx-auto leading-relaxed">
                We are building the internet's most trusted marketplace for brands and creators to build authentic, highly successful marketing campaigns.
            </p>
        </div>
    </div>

    <!-- Content Section -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-20">
            <div>
                <h2 class="text-3xl font-poppins font-bold text-slate-900 mb-6">Our Mission</h2>
                <p class="text-slate-600 text-lg leading-relaxed mb-4">
                    At InfluenceHub, we believe that influencer marketing shouldn't be complicated. Our mission is to democratize the creator economy by providing an open, transparent, and fair platform where brands of all sizes can discover and collaborate with talented creators from around the globe.
                </p>
                <p class="text-slate-600 text-lg leading-relaxed">
                    By eliminating middlemen and utilizing smart matching algorithms, we ensure that creators get paid what they deserve, and brands get genuine ROI on their campaigns.
                </p>
            </div>
            <div class="rounded-2xl overflow-hidden shadow-2xl">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Team collaborating" class="w-full h-auto object-cover hover:scale-105 transition-transform duration-500">
            </div>
        </div>

        <!-- Values -->
        <h2 class="text-3xl font-poppins font-bold text-center text-slate-900 mb-12">Our Core Values</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 text-center hover:shadow-lg transition-shadow">
                <div class="w-16 h-16 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl mx-auto mb-6">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-3">Transparency</h3>
                <p class="text-slate-600 leading-relaxed">No hidden fees or sketchy contracts. We enforce clear agreements and transparent pricing for every single campaign.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 text-center hover:shadow-lg transition-shadow">
                <div class="w-16 h-16 rounded-full bg-pink-50 text-pink-600 flex items-center justify-center text-2xl mx-auto mb-6">
                    <i class="fa-solid fa-handshake"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-3">Authenticity</h3>
                <p class="text-slate-600 leading-relaxed">We strictly verify all influencers to combat fake engagement. Brand trust is the cornerstone of InfluenceHub.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 text-center hover:shadow-lg transition-shadow">
                <div class="w-16 h-16 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center text-2xl mx-auto mb-6">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-3">Innovation</h3>
                <p class="text-slate-600 leading-relaxed">Always pushing the boundaries. From advanced analytics to automated payouts, we give you the best tools available.</p>
            </div>
        </div>
    </div>
</main>
@endsection

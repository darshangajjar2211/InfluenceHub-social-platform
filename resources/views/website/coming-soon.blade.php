@extends('website.layouts.app')
@section('title', 'InfluenceHub - ' . ($pageName ?? 'Coming Soon'))
@section('content')
<main class="pt-32 pb-24 bg-slate-50 min-h-[80vh] flex flex-col items-center justify-center text-center">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="w-24 h-24 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-4xl mx-auto mb-8 shadow-sm">
            <i class="fa-solid fa-person-digging"></i>
        </div>

        <h1 class="text-4xl md:text-5xl font-poppins font-bold text-slate-900 mb-6">
            {{ $pageName ?? 'This Page' }} is Coming Soon
        </h1>
        
        <p class="text-xl text-slate-600 mb-10 leading-relaxed max-w-2xl mx-auto">
            We are working hard to bring you the best experience possible. This feature will be launching in our next major update. Stay tuned!
        </p>

        <a href="{{ route('website.home') }}" class="btn-primary px-8 py-3.5 rounded-full font-medium shadow-md text-lg inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Back to Homepage
        </a>
    </div>
</main>
@endsection

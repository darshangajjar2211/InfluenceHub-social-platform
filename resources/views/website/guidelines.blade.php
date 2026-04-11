@extends('website.layouts.app')
@section('title', 'InfluenceHub - Creator Guidelines')
@section('content')
<main class="pt-28 pb-16 bg-white min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-12">
            <span class="bg-purple-100 text-purple-700 text-sm font-semibold px-4 py-1.5 rounded-full inline-block mb-4">Guidelines</span>
            <h1 class="text-4xl font-poppins font-bold text-slate-900 mb-4">Creator Code of Conduct</h1>
            <p class="text-slate-500 text-lg">Maintaining trust and authenticity on the InfluenceHub platform.</p>
        </div>

        <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed space-y-8">
            
            <div class="bg-indigo-50 border-l-4 border-indigo-600 p-6 rounded-r-xl">
                <h3 class="text-xl font-bold text-indigo-900 mb-2 mt-0">Our Philosophy</h3>
                <p class="text-indigo-800 m-0">InfluenceHub is built on mutual respect between creators and brands. These guidelines exist to ensure a safe, professional, and highly effective environment for everyone involved.</p>
            </div>

            <div>
                <h3 class="text-2xl font-bold text-slate-800 flex items-center gap-2"><i class="fa-solid fa-check-circle text-emerald-500"></i> Do's</h3>
                <ul class="list-none pl-0 space-y-4 mt-4">
                    <li class="flex items-start gap-3">
                        <div class="mt-1 w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0"><i class="fa-solid fa-check text-xs"></i></div>
                        <div>
                            <strong class="text-slate-800 d-block">Be Authentic.</strong>
                            Create content that aligns with your true voice. Don't endorse products you wouldn't personally use or recommend to a friend.
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="mt-1 w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0"><i class="fa-solid fa-check text-xs"></i></div>
                        <div>
                            <strong class="text-slate-800 d-block">Communicate Clearly.</strong>
                            Respond to brand messages within 48 hours. If a campaign is delayed, proactively communicate the new timeline to the brand.
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="mt-1 w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0"><i class="fa-solid fa-check text-xs"></i></div>
                        <div>
                            <strong class="text-slate-800 d-block">Disclose Partnerships.</strong>
                            Always follow FTC (or your local equivalent) guidelines. Use #ad or #sponsored clearly in your captions and videos.
                        </div>
                    </li>
                </ul>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-2xl font-bold text-slate-800 flex items-center gap-2"><i class="fa-solid fa-xmark-circle text-red-500"></i> Don'ts</h3>
                <ul class="list-none pl-0 space-y-4 mt-4">
                    <li class="flex items-start gap-3">
                        <div class="mt-1 w-6 h-6 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0"><i class="fa-solid fa-xmark text-xs"></i></div>
                        <div>
                            <strong class="text-slate-800 d-block">Fake Metrics.</strong>
                            Purchasing followers, likes, comments, or using engagement pods is strictly prohibited and will result in immediate permanent account suspension.
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="mt-1 w-6 h-6 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0"><i class="fa-solid fa-xmark text-xs"></i></div>
                        <div>
                            <strong class="text-slate-800 d-block">Plagiarize Content.</strong>
                            Do not steal content from other creators. Your campaign deliverables must be 100% original.
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="mt-1 w-6 h-6 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0"><i class="fa-solid fa-xmark text-xs"></i></div>
                        <div>
                            <strong class="text-slate-800 d-block">Ghost Brands.</strong>
                            Accepting free product or escrow payments and then ignoring brand communications constitutes fraud and will be handled accordingly.
                        </div>
                    </li>
                </ul>
            </div>

        </div>

    </div>
</main>
@endsection

@extends('website.layouts.app')
@section('title', 'InfluenceHub - Careers')
@section('content')
<main class="pt-28 pb-20 bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-4xl md:text-5xl font-poppins font-bold text-slate-900 mb-6">Come work with us</h1>
            <p class="text-xl text-slate-600">We are a fully remote team building the future of the creator economy. Join us on our mission to empower creators globally.</p>
        </div>

        <div class="max-w-4xl mx-auto">
            <h2 class="text-2xl font-bold text-slate-900 mb-6">Open Positions</h2>
            
            <div class="space-y-4">
                <!-- Job 1 -->
                <a href="#" class="block bg-slate-50 border border-slate-200 rounded-2xl p-6 hover:border-indigo-300 hover:bg-indigo-50/50 transition-colors group">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 group-hover:text-indigo-600 transition-colors mb-2">Senior Full-Stack Engineer</h3>
                            <div class="flex flex-wrap gap-2 text-sm text-slate-500">
                                <span class="bg-white px-3 py-1 rounded-md border border-slate-200"><i class="fa-solid fa-location-dot mr-1"></i> Remote (US/EU)</span>
                                <span class="bg-white px-3 py-1 rounded-md border border-slate-200"><i class="fa-solid fa-code mr-1"></i> Engineering</span>
                                <span class="bg-white px-3 py-1 rounded-md border border-slate-200"><i class="fa-regular fa-clock mr-1"></i> Full-time</span>
                            </div>
                        </div>
                        <i class="fa-solid fa-arrow-right text-slate-400 group-hover:text-indigo-600 transform group-hover:translate-x-1 transition-all"></i>
                    </div>
                </a>

                <!-- Job 2 -->
                <a href="#" class="block bg-slate-50 border border-slate-200 rounded-2xl p-6 hover:border-indigo-300 hover:bg-indigo-50/50 transition-colors group">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 group-hover:text-indigo-600 transition-colors mb-2">Creator Success Manager</h3>
                            <div class="flex flex-wrap gap-2 text-sm text-slate-500">
                                <span class="bg-white px-3 py-1 rounded-md border border-slate-200"><i class="fa-solid fa-location-dot mr-1"></i> Remote (Global)</span>
                                <span class="bg-white px-3 py-1 rounded-md border border-slate-200"><i class="fa-solid fa-users mr-1"></i> Customer Success</span>
                                <span class="bg-white px-3 py-1 rounded-md border border-slate-200"><i class="fa-regular fa-clock mr-1"></i> Full-time</span>
                            </div>
                        </div>
                        <i class="fa-solid fa-arrow-right text-slate-400 group-hover:text-indigo-600 transform group-hover:translate-x-1 transition-all"></i>
                    </div>
                </a>

                <!-- Job 3 -->
                <a href="#" class="block bg-slate-50 border border-slate-200 rounded-2xl p-6 hover:border-indigo-300 hover:bg-indigo-50/50 transition-colors group">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div>
                            <h3 class="text-xl font-bold text-slate-900 group-hover:text-indigo-600 transition-colors mb-2">Product Designer</h3>
                            <div class="flex flex-wrap gap-2 text-sm text-slate-500">
                                <span class="bg-white px-3 py-1 rounded-md border border-slate-200"><i class="fa-solid fa-location-dot mr-1"></i> Remote (US/Canada)</span>
                                <span class="bg-white px-3 py-1 rounded-md border border-slate-200"><i class="fa-solid fa-pen-nib mr-1"></i> Design</span>
                                <span class="bg-white px-3 py-1 rounded-md border border-slate-200"><i class="fa-regular fa-clock mr-1"></i> Full-time</span>
                            </div>
                        </div>
                        <i class="fa-solid fa-arrow-right text-slate-400 group-hover:text-indigo-600 transform group-hover:translate-x-1 transition-all"></i>
                    </div>
                </a>
            </div>
            
            <div class="mt-12 text-center bg-indigo-50 rounded-2xl p-8">
                <h3 class="text-xl font-bold text-slate-900 mb-2">Don't see a fit?</h3>
                <p class="text-slate-600 mb-4">We are always looking for talented people to join our team. Send us your resume!</p>
                <a href="mailto:careers@collabnest.com" class="text-indigo-600 font-semibold hover:underline">careers@collabnest.com</a>
            </div>
        </div>
    </div>
</main>
@endsection

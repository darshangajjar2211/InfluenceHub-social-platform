@extends('website.layouts.app')
@section('title', 'InfluenceHub - Post a Campaign')
@section('content')
<main class="pt-28 pb-20 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-10 text-center">
            <h1 class="text-3xl md:text-4xl font-poppins font-bold text-slate-900 mb-4">Create a New Campaign</h1>
            <p class="text-slate-600">Fill out the details below to attract the best creators for your brand.</p>
        </div>

        <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <form action="#" method="POST" class="space-y-8">
                
                <!-- Basic Details -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">1. Basic Details</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Campaign Name</label>
                            <input type="text" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="e.g. Summer Fitness Gear Launch">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Campaign Description</label>
                            <textarea rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="Describe the product, the goal of the campaign, and what you want the creator to highlight..."></textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Category</label>
                                <select class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all">
                                    <option>Fashion & Apparel</option>
                                    <option>Health & Fitness</option>
                                    <option>Technology</option>
                                    <option>Beauty</option>
                                    <option>Gaming</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Target Platform</label>
                                <select class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all">
                                    <option>Instagram</option>
                                    <option>TikTok</option>
                                    <option>YouTube</option>
                                    <option>X (Twitter)</option>
                                    <option>Multiple</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Compensation & Deliverables -->
                <div>
                    <h3 class="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">2. Deliverables & Compensation</h3>
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Content Type</label>
                                <select class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all">
                                    <option>Dedicated Video (YouTube)</option>
                                    <option>Shorts / Reels / TikTok</option>
                                    <option>Feed Post + Story</option>
                                    <option>Stream Sponsorship</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Budget per Creator (₹)</label>
                                <input type="number" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="500">
                            </div>
                        </div>
                        <div class="flex items-center gap-3 bg-indigo-50 p-4 rounded-xl text-indigo-700 text-sm">
                            <i class="fa-solid fa-gift text-xl"></i>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                                <span>I am also offering free product/merchandise on top of cash payment.</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Action -->
                <div class="pt-4">
                    <button type="submit" class="w-full btn-primary py-4 rounded-xl font-medium text-lg shadow-lg hover:shadow-xl transition-all">
                        Publish Campaign to Marketplace
                    </button>
                    <p class="text-center text-xs text-slate-500 mt-4">Note: If you do not have an account, you will be asked to create a Brand account to manage this campaign.</p>
                </div>

            </form>
        </div>

    </div>
</main>
@endsection

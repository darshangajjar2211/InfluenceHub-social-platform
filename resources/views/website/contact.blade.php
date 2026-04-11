@extends('website.layouts.app')
@section('title', 'InfluenceHub - Contact Us')
@section('content')
<main class="pt-28 pb-16 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h1 class="text-4xl md:text-5xl font-poppins font-bold text-slate-900 mb-6">Get in Touch</h1>
            <p class="text-xl text-slate-600">Have questions about InfluenceHub? Our team is here to help you navigate brand partnerships and creator growth.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Contact Info Cards -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 mb-1">Email Us</h3>
                        <p class="text-slate-500 mb-2">Our friendly team is here to help.</p>
                        <a href="mailto:hello@collabnest.com" class="text-indigo-600 font-medium hover:underline">hello@collabnest.com</a>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 mb-1">Visit Us</h3>
                        <p class="text-slate-500 mb-2">Come say hello at our office HQ.</p>
                        <span class="text-slate-700 font-medium">100 Market St, Suite 300<br>San Francisco, CA 94105</span>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl shrink-0">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 mb-1">Call Us</h3>
                        <p class="text-slate-500 mb-2">Mon-Fri from 8am to 5pm.</p>
                        <a href="tel:+15551234567" class="text-slate-700 font-medium hover:text-indigo-600">+1 (555) 123-4567</a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <div class="bg-white p-8 md:p-10 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100">
                    <form action="#" method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-slate-700 mb-2">First Name</label>
                                <input type="text" id="first_name" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="Jane">
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-slate-700 mb-2">Last Name</label>
                                <input type="text" id="last_name" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="Smith">
                            </div>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                            <input type="email" id="email" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="jane@example.com">
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-medium text-slate-700 mb-2">Subject</label>
                            <select id="subject" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all">
                                <option>General Inquiry</option>
                                <option>Brand Partnership</option>
                                <option>Creator Dispute</option>
                                <option>Technical Support</option>
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-slate-700 mb-2">Message</label>
                            <textarea id="message" rows="5" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" placeholder="How can we help you?"></textarea>
                        </div>

                        <button type="submit" class="w-full btn-primary py-4 rounded-xl font-medium text-lg shadow-lg hover:shadow-xl transition-all">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

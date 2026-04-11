<nav class="fixed w-full z-50 glass-nav transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('website.home') }}" class="flex items-center gap-3 group">
                        <svg class="w-10 h-10 md:w-12 md:h-12 flex-shrink-0 transition-transform duration-500 group-hover:scale-110 group-hover:rotate-12" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="ihub-grad1" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#4f46e5" /><stop offset="100%" stop-color="#ec4899" /></linearGradient>
                                <linearGradient id="ihub-grad2" x1="100%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#0ea5e9" /><stop offset="100%" stop-color="#8b5cf6" /></linearGradient>
                            </defs>
                            <path d="M50 15 L85 35 L85 75 L50 95 L15 75 L15 35 Z" fill="url(#ihub-grad1)" opacity="0.15"/>
                            <path d="M50 15 L85 35 L85 75 L50 95 L15 75 L15 35 Z" stroke="url(#ihub-grad1)" stroke-width="4" stroke-linejoin="round"/>
                            <circle cx="50" cy="55" r="18" fill="url(#ihub-grad2)"/>
                            <path d="M50 55 L50 15 M50 55 L15 75 M50 55 L85 75" stroke="#ffffff" stroke-width="4" stroke-linecap="round"/>
                            <circle cx="50" cy="15" r="6" fill="#4f46e5"/><circle cx="15" cy="75" r="6" fill="#ec4899"/><circle cx="85" cy="75" r="6" fill="#0ea5e9"/>
                            <circle cx="50" cy="55" r="8" fill="#ffffff"/>
                        </svg>
                        <div class="flex items-center group">
                            <span class="font-poppins text-3xl md:text-4xl uppercase leading-none flex items-center tracking-wider transition-all duration-300" style="letter-spacing: 0.08em;">
                               <span class="font-black text-lg text-slate-800">INFLUENCE</span>
                               <span class="font-medium text-purple-500 ml-1">HUB</span>
                            </span>
                        </div>
                    </a>
                </div>
                <div class="hidden md:flex space-x-8 items-center font-medium text-slate-600">
                    <a href="{{ route('website.home') }}" class="active" class="text-indigo-600 font-semibold hover:text-indigo-600 transition-colors">Home</a>
                    <a href="{{ route('website.influencers') }}" class="active" class="hover:text-indigo-600 transition-colors">Explore Influencers</a>
                    <a href="{{ route('brand.dashboard') }}" class="active" class="hover:text-indigo-600 transition-colors">For Brands</a>
                    <a href="{{ route('influencer.dashboard') }}" class="active" class="hover:text-indigo-600 transition-colors">For Influencers</a>
                </div>
                <div class="hidden md:flex space-x-4 items-center">
                    @auth
                        @if(auth()->user()->role !== 'admin')
                            <div class="flex items-center gap-4">
                                <a href="{{ route('website.profile') }}" class="flex items-center gap-2 text-slate-700 font-medium hover:text-indigo-600 transition-colors">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold border border-indigo-200">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <span class="max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                                </a>
                                <form action="{{ route('logout') }}" method="POST" class="inline m-0 p-0">
                                    @csrf
                                    <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 px-4 py-2 rounded-full font-medium transition duration-200 text-sm flex items-center gap-2">
                                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                                    </button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="text-slate-600 font-medium hover:text-indigo-600 transition-colors">Login</a>
                            <a href="{{ route('register') }}" class="btn-primary px-5 py-2.5 rounded-full font-medium shadow-md">Register</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-slate-600 font-medium hover:text-indigo-600 transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="btn-primary px-5 py-2.5 rounded-full font-medium shadow-md">Register</a>
                    @endauth
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button class="text-slate-600 hover:text-indigo-600 focus:outline-none">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>
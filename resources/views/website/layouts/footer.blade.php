<!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 pt-16 pb-8 text-slate-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <a href="{{ route('website.home') }}" class="flex items-center gap-3 mb-6 group">
                        <svg class="w-10 h-10 md:w-12 md:h-12 flex-shrink-0 transition-transform duration-500 group-hover:scale-110 group-hover:rotate-12" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="ihub-grad1-d" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#6366f1" /><stop offset="100%" stop-color="#f472b6" /></linearGradient>
                                <linearGradient id="ihub-grad2-d" x1="100%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#38bdf8" /><stop offset="100%" stop-color="#a855f7" /></linearGradient>
                            </defs>
                            <path d="M50 15 L85 35 L85 75 L50 95 L15 75 L15 35 Z" fill="url(#ihub-grad1-d)" opacity="0.2"/>
                            <path d="M50 15 L85 35 L85 75 L50 95 L15 75 L15 35 Z" stroke="url(#ihub-grad1-d)" stroke-width="4" stroke-linejoin="round"/>
                            <circle cx="50" cy="55" r="18" fill="url(#ihub-grad2-d)"/>
                            <path d="M50 55 L50 15 M50 55 L15 75 M50 55 L85 75" stroke="#1e293b" stroke-width="4" stroke-linecap="round"/>
                            <circle cx="50" cy="15" r="6" fill="#a855f7"/><circle cx="15" cy="75" r="6" fill="#f472b6"/><circle cx="85" cy="75" r="6" fill="#38bdf8"/>
                            <circle cx="50" cy="55" r="8" fill="#ffffff"/>
                        </svg>
                        <div class="flex items-center group">
                            <span class="font-poppins text-3xl md:text-4xl uppercase leading-none flex items-center tracking-wider transition-all duration-300" style="letter-spacing: 0.08em;">
                                <span class="font-black text-white">INFLUENCE</span>
                                <span class="font-medium text-slate-400 ml-1 opacity-90 group-hover:opacity-100 transition-opacity">HUB</span>
                            </span>
                        </div>
                    </a>
                    <p class="text-slate-400 text-sm mb-6 leading-relaxed">
                        Connecting elite brands with world-class creators for impactful marketing campaigns.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-indigo-500 hover:text-white transition-colors"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-pink-500 hover:text-white transition-colors"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-colors"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-white font-poppins font-semibold mb-4">For Brands</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('website.influencers') }}" class="hover:text-white transition-colors">Find Creators</a></li>
                        <li><a href="{{ route('website.post-campaign') }}" class="hover:text-white transition-colors">Post Campaign</a></li>
                        <li><a href="{{ route('brand.dashboard') }}" class="hover:text-white transition-colors">Brand Dashboard</a></li>
                        <li><a href="{{ route('website.pricing') }}" class="hover:text-white transition-colors">Pricing</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-poppins font-semibold mb-4">For Creators</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Join as Creator</a></li>
                        <li><a href="{{ route('website.find-campaigns') }}" class="hover:text-white transition-colors">Find Campaigns</a></li>
                        <li><a href="{{ route('influencer.dashboard') }}" class="hover:text-white transition-colors">Creator Dashboard</a></li>
                        <li><a href="{{ route('website.guidelines') }}" class="hover:text-white transition-colors">Creator Guidelines</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-white font-poppins font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('website.about') }}" class="hover:text-white transition-colors">About Us</a></li>
                        <li><a href="{{ route('website.careers') }}" class="hover:text-white transition-colors">Careers</a></li>
                        <li><a href="{{ route('website.blog') }}" class="hover:text-white transition-colors">Blog</a></li>
                        <li><a href="{{ route('website.contact') }}" class="hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-slate-500">
                <p>&copy; 2026 InfluenceHub. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="{{ route('website.privacy') }}" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="{{ route('website.terms') }}" class="hover:text-white transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Navbar blur on scroll
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 20) {
                nav.classList.add('shadow-sm');
                nav.classList.replace('bg-white/85', 'bg-white/95');
            } else {
                nav.classList.remove('shadow-sm');
                nav.classList.replace('bg-white/95', 'bg-white/85');
            }
        });
    </script>
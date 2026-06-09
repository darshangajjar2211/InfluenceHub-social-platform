<!-- Sidebar -->
<aside class="w-64 bg-slate-900 text-slate-300 flex flex-col h-screen sticky top-0 shrink-0">
    <div class="h-20 flex items-center px-6 border-b border-slate-800 cursor-pointer group gap-3">
        <svg class="w-10 h-10 flex-shrink-0 transition-transform duration-500 group-hover:scale-110 group-hover:rotate-12" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="ihub-grad1-sidebar" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#6366f1" /><stop offset="100%" stop-color="#f472b6" /></linearGradient>
                <linearGradient id="ihub-grad2-sidebar" x1="100%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#38bdf8" /><stop offset="100%" stop-color="#a855f7" /></linearGradient>
            </defs>
            <path d="M50 15 L85 35 L85 75 L50 95 L15 75 L15 35 Z" fill="url(#ihub-grad1-sidebar)" opacity="0.2"/>
            <path d="M50 15 L85 35 L85 75 L50 95 L15 75 L15 35 Z" stroke="url(#ihub-grad1-sidebar)" stroke-width="4" stroke-linejoin="round"/>
            <circle cx="50" cy="55" r="18" fill="url(#ihub-grad2-sidebar)"/>
            <path d="M50 55 L50 15 M50 55 L15 75 M50 55 L85 75" stroke="#0f172a" stroke-width="4" stroke-linecap="round"/>
            <circle cx="50" cy="15" r="6" fill="#a855f7"/><circle cx="15" cy="75" r="6" fill="#f472b6"/><circle cx="85" cy="75" r="6" fill="#38bdf8"/>
            <circle cx="50" cy="55" r="8" fill="#ffffff"/>
        </svg>
        <div class="flex items-center group">
            <span class="font-poppins text-2x2 uppercase leading-none flex items-center tracking-wider transition-all duration-300" style="letter-spacing: 0.08em;">
                <span class="font-black text-white">INFLUENCE</span>
                <span class="font-medium text-slate-400 ml-1 opacity-90 group-hover:opacity-100 transition-opacity">HUB</span>
            </span>
        </div>
    </div>
    <div class="p-6">
        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4">Main Menu</div>
        <nav class="space-y-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-primary/10 text-white font-medium' : 'hover:bg-slate-800 hover:text-white transition' }} group">
                <i data-feather="grid" class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-primary' : 'text-slate-500 group-hover:text-slate-400' }}"></i>
                Dashboard
            </a>
            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.users') ? 'bg-primary/10 text-white font-medium' : 'hover:bg-slate-800 hover:text-white transition' }} group">
                <i data-feather="users" class="w-5 h-5 {{ request()->routeIs('admin.users') ? 'text-primary' : 'text-slate-500 group-hover:text-slate-400' }}"></i>
                User Management
            </a>
            <a href="{{ route('admin.influencers') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.influencers') ? 'bg-primary/10 text-white font-medium' : 'hover:bg-slate-800 hover:text-white transition' }} group">
                <i data-feather="star" class="w-5 h-5 {{ request()->routeIs('admin.influencers') ? 'text-primary' : 'text-slate-500 group-hover:text-slate-400' }}"></i>
                Influencers
            </a>
            <a href="{{ route('admin.approvals') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.approvals') ? 'bg-primary/10 text-white font-medium' : 'hover:bg-slate-800 hover:text-white transition' }} group">
                <i data-feather="check-circle" class="w-5 h-5 {{ request()->routeIs('admin.approvals') ? 'text-primary' : 'text-slate-500 group-hover:text-slate-400' }}"></i>
                Influencer Approvals
            </a>
            <a href="{{ route('admin.brands') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.brands') ? 'bg-primary/10 text-white font-medium' : 'hover:bg-slate-800 hover:text-white transition' }} group">
                <i data-feather="briefcase" class="w-5 h-5 {{ request()->routeIs('admin.brands') ? 'text-primary' : 'text-slate-500 group-hover:text-slate-400' }}"></i>
                Brands
            </a>
            <a href="{{ route('admin.brand-approvals') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.brand-approvals') ? 'bg-primary/10 text-white font-medium' : 'hover:bg-slate-800 hover:text-white transition' }} group">
                <i data-feather="check-square" class="w-5 h-5 {{ request()->routeIs('admin.brand-approvals') ? 'text-primary' : 'text-slate-500 group-hover:text-slate-400' }}"></i>
                Brand Approvals
            </a>
            <a href="{{ route('admin.messages') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.messages') ? 'bg-primary/10 text-white font-medium' : 'hover:bg-slate-800 hover:text-white transition' }} group">
                <i data-feather="message-square" class="w-5 h-5 {{ request()->routeIs('admin.messages') ? 'text-primary' : 'text-slate-500 group-hover:text-slate-400' }}"></i>
                Messages
            </a>
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-4">Content</div>
            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.categories.*') ? 'bg-primary/10 text-white font-medium' : 'hover:bg-slate-800 hover:text-white transition' }} group">
                <i data-feather="grid" class="w-5 h-5 {{ request()->routeIs('admin.categories.*') ? 'text-primary' : 'text-slate-500 group-hover:text-slate-400' }}"></i>
                Categories
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('admin.testimonials.*') ? 'bg-primary/10 text-white font-medium' : 'hover:bg-slate-800 hover:text-white transition' }} group">
                <i data-feather="message-circle" class="w-5 h-5 {{ request()->routeIs('admin.testimonials.*') ? 'text-primary' : 'text-slate-500 group-hover:text-slate-400' }}"></i>
                Testimonials
            </a>
        </nav>
    </div>
    <div class="mt-auto p-4 border-t border-slate-800">
        <a href="{{ route('website.home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-800 hover:text-white transition text-slate-400 group">
            <i data-feather="arrow-left" class="w-5 h-5"></i>
            Back to Website
        </a>
    </div>
</aside>

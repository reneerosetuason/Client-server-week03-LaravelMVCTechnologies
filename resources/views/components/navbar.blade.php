<nav class="bg-black sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="#A100FF" stroke-width="1.5" stroke-linejoin="round"/>
                </svg>
                <span class="text-white font-bold text-lg tracking-tight">accenture</span>
            </a>
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-white hover:text-[#A100FF] transition text-sm font-medium {{ request()->routeIs('home') ? 'text-[#A100FF]' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="text-white hover:text-[#A100FF] transition text-sm font-medium {{ request()->routeIs('about') ? 'text-[#A100FF]' : '' }}">About</a>
                <a href="{{ route('services') }}" class="text-white hover:text-[#A100FF] transition text-sm font-medium {{ request()->routeIs('services') ? 'text-[#A100FF]' : '' }}">Services</a>
                <a href="{{ route('contact') }}" class="text-white hover:text-[#A100FF] transition text-sm font-medium {{ request()->routeIs('contact') ? 'text-[#A100FF]' : '' }}">Contact</a>
            </div>
            <a href="{{ route('contact') }}" class="hidden md:inline-block bg-[#A100FF] hover:bg-[#8a00d9] text-white text-sm font-semibold px-5 py-2 rounded-full transition">Get in Touch</a>
            <button id="menu-btn" class="md:hidden text-white p-2" aria-label="Toggle menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>
    <div id="mobile-menu" class="hidden md:hidden bg-black border-t border-gray-800">
        <div class="px-4 py-3 space-y-2">
            <a href="{{ route('home') }}" class="block text-white hover:text-[#A100FF] py-2 {{ request()->routeIs('home') ? 'text-[#A100FF]' : '' }}">Home</a>
            <a href="{{ route('about') }}" class="block text-white hover:text-[#A100FF] py-2 {{ request()->routeIs('about') ? 'text-[#A100FF]' : '' }}">About</a>
            <a href="{{ route('services') }}" class="block text-white hover:text-[#A100FF] py-2 {{ request()->routeIs('services') ? 'text-[#A100FF]' : '' }}">Services</a>
            <a href="{{ route('contact') }}" class="block text-white hover:text-[#A100FF] py-2 {{ request()->routeIs('contact') ? 'text-[#A100FF]' : '' }}">Contact</a>
        </div>
    </div>
</nav>

<script>
    document.getElementById('menu-btn').addEventListener('click', function () {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
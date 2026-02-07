@php
    $locale = session('locale', 'id');
    $profile = \App\Models\Profile::getCachedStatic(['name']);
@endphp

<nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 dark:bg-gray-950/80 backdrop-blur-lg border-b border-gray-200/50 dark:border-gray-800/50 transition-all duration-300">
    <div class="section-container">
        <div class="flex items-center justify-between h-16 md:h-20">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white font-bold text-lg group-hover:scale-110 transition-transform shadow-lg shadow-primary-500/20">
                    {{ substr($profile->name ?? 'P', 0, 1) }}
                </div>
                <span class="font-bold text-xl hidden sm:block dark:text-white">{{ $profile->name ?? 'Portfolio' }}</span>
            </a>
            
            {{-- Desktop Navigation --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'text-primary-500 dark:text-primary-400' : '' }}">
                    {{ $locale === 'en' ? 'Home' : 'Beranda' }}
                </a>
                <a href="{{ route('portfolio') }}" class="nav-link {{ request()->routeIs('portfolio*') ? 'text-primary-500 dark:text-primary-400' : '' }}">
                    Portfolio
                </a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'text-primary-500 dark:text-primary-400' : '' }}">
                    {{ $locale === 'en' ? 'About' : 'Tentang' }}
                </a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'text-primary-500 dark:text-primary-400' : '' }}">
                    {{ $locale === 'en' ? 'Contact' : 'Kontak' }}
                </a>
            </div>
            
            {{-- Actions --}}
            <div class="flex items-center gap-3">
                {{-- Language Toggle --}}
                <div class="flex items-center bg-gray-100 dark:bg-gray-900 rounded-lg p-1">
                    <a href="{{ route('locale.switch', 'id') }}" 
                       class="px-2 py-1 text-sm rounded {{ $locale === 'id' ? 'bg-white dark:bg-gray-800 shadow-sm text-primary-600 dark:text-primary-400' : 'text-gray-500 dark:text-gray-400' }} transition-all">
                        ID
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}" 
                       class="px-2 py-1 text-sm rounded {{ $locale === 'en' ? 'bg-white dark:bg-gray-800 shadow-sm text-primary-600 dark:text-primary-400' : 'text-gray-500 dark:text-gray-400' }} transition-all">
                        EN
                    </a>
                </div>
                
                {{-- Dark Mode Toggle --}}
                <button onclick="toggleDarkMode()" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-900 text-gray-600 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-800 transition-colors">
                    <i class="fas fa-moon dark:hidden"></i>
                    <i class="fas fa-sun hidden dark:block text-yellow-400"></i>
                </button>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn-primary py-2 px-4 text-sm">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary py-2 px-4 text-sm">
                        Login
                    </a>
                @endauth
                
                {{-- Mobile Menu Button --}}
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg bg-gray-100 dark:bg-gray-900 text-gray-600 dark:text-gray-400">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
        
        {{-- Mobile Navigation --}}
        <div id="mobile-menu" class="hidden md:hidden pb-4">
            <div class="flex flex-col gap-2">
                <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-900 {{ request()->routeIs('home') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-500' : 'dark:text-gray-300' }}">
                    {{ $locale === 'en' ? 'Home' : 'Beranda' }}
                </a>
                <a href="{{ route('portfolio') }}" class="px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-900 {{ request()->routeIs('portfolio*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-500' : 'dark:text-gray-300' }}">
                    Portfolio
                </a>
                <a href="{{ route('about') }}" class="px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-900 {{ request()->routeIs('about') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-500' : 'dark:text-gray-300' }}">
                    {{ $locale === 'en' ? 'About' : 'Tentang' }}
                </a>
                <a href="{{ route('contact') }}" class="px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-900 {{ request()->routeIs('contact') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-500' : 'dark:text-gray-300' }}">
                    {{ $locale === 'en' ? 'Contact' : 'Kontak' }}
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
    document.getElementById('mobile-menu-btn')?.addEventListener('click', () => {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>

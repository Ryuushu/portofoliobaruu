@php
    $locale = session('locale', 'id');
    $profile = \App\Models\Profile::getCachedStatic(['name', 'github_url', 'linkedin_url', 'instagram_url', 'twitter_url']);
@endphp

<footer class="bg-gray-900 text-gray-300 mt-20">
    <div class="section-container py-12">
        <div class="grid md:grid-cols-3 gap-8">
            {{-- Brand --}}
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white font-bold text-lg">
                        {{ substr($profile->name ?? 'P', 0, 1) }}
                    </div>
                    <span class="font-bold text-xl text-white">{{ $profile->name ?? 'Portfolio' }}</span>
                </div>
                <p class="text-sm text-gray-400">
                    {{ $locale === 'en' ? 'Building amazing digital experiences.' : 'Membangun pengalaman digital yang menakjubkan.' }}
                </p>
            </div>
            
            {{-- Quick Links --}}
            <div>
                <h4 class="font-semibold text-white mb-4">{{ $locale === 'en' ? 'Quick Links' : 'Tautan Cepat' }}</h4>
                <div class="flex flex-col gap-2">
                    <a href="{{ route('home') }}" class="hover:text-primary-400 transition-colors">{{ $locale === 'en' ? 'Home' : 'Beranda' }}</a>
                    <a href="{{ route('portfolio') }}" class="hover:text-primary-400 transition-colors">Portfolio</a>
                    <a href="{{ route('about') }}" class="hover:text-primary-400 transition-colors">{{ $locale === 'en' ? 'About' : 'Tentang' }}</a>
                    <a href="{{ route('contact') }}" class="hover:text-primary-400 transition-colors">{{ $locale === 'en' ? 'Contact' : 'Kontak' }}</a>
                </div>
            </div>
            
            {{-- Social Links --}}
            <div>
                <h4 class="font-semibold text-white mb-4">{{ $locale === 'en' ? 'Connect' : 'Sosial Media' }}</h4>
                <div class="flex gap-4">
                    @if($profile?->github_url)
                    <a href="{{ $profile->github_url }}" target="_blank" class="w-10 h-10 rounded-lg bg-gray-800 hover:bg-primary-500 flex items-center justify-center transition-all hover:-translate-y-1">
                        <i class="fab fa-github"></i>
                    </a>
                    @endif
                    @if($profile?->linkedin_url)
                    <a href="{{ $profile->linkedin_url }}" target="_blank" class="w-10 h-10 rounded-lg bg-gray-800 hover:bg-primary-500 flex items-center justify-center transition-all hover:-translate-y-1">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    @endif
                    @if($profile?->instagram_url)
                    <a href="{{ $profile->instagram_url }}" target="_blank" class="w-10 h-10 rounded-lg bg-gray-800 hover:bg-primary-500 flex items-center justify-center transition-all hover:-translate-y-1">
                        <i class="fab fa-instagram"></i>
                    </a>
                    @endif
                    @if($profile?->twitter_url)
                    <a href="{{ $profile->twitter_url }}" target="_blank" class="w-10 h-10 rounded-lg bg-gray-800 hover:bg-primary-500 flex items-center justify-center transition-all hover:-translate-y-1">
                        <i class="fab fa-twitter"></i>
                    </a>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} {{ $profile->name ?? 'Portfolio' }}. {{ $locale === 'en' ? 'All rights reserved.' : 'Hak cipta dilindungi.' }}</p>
        </div>
    </div>
</footer>

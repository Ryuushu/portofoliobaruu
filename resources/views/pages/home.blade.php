@extends('layouts.app')

@section('title', $locale === 'en' ? 'Home' : 'Beranda')

@section('content')
{{-- Hero Section --}}
<section class="min-h-screen flex items-center justify-center relative overflow-hidden pt-20">
    {{-- Background Effects --}}
    <div class="absolute inset-0 bg-animated-gradient opacity-10"></div>
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-primary-500/30 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-accent-500/30 rounded-full blur-3xl animate-float" style="animation-delay: -2s;"></div>
    
    <div class="section-container relative z-10 text-center py-20">
        {{-- Avatar --}}
        @if($profile?->avatar)
        <div class="mb-8 reveal">
            <div class="w-40 h-40 mx-auto rounded-full bg-gradient-to-br from-primary-500 to-accent-500 p-1 animate-glow">
                <img src="{{ Storage::url($profile->avatar) }}" alt="{{ $profile->name }}" class="w-full h-full object-cover rounded-full" loading="lazy">
            </div>
        </div>
        @else
        <div class="mb-8 reveal">
            <div class="w-40 h-40 mx-auto rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white text-6xl font-bold animate-glow">
                {{ substr($profile->name ?? 'P', 0, 1) }}
            </div>
        </div>
        @endif
        
        {{-- Greeting --}}
        <p class="text-lg text-primary-500 font-medium mb-2 reveal">
            {{ $locale === 'en' ? "Hello, I'm" : 'Halo, Saya' }}
        </p>
        
        {{-- Name --}}
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-4 reveal">
            <span class="gradient-text">{{ $profile->name ?? 'Your Name' }}</span>
        </h1>
        
        {{-- Title --}}
        <h2 class="text-xl md:text-2xl text-gray-600 dark:text-gray-400 mb-6 reveal">
            {{ $profile->title ?? ($locale === 'en' ? 'Full Stack Developer' : 'Full Stack Developer') }}
        </h2>
        
        {{-- Subtitle --}}
        <p class="text-lg prose-custom max-w-2xl mx-auto mb-8 reveal">
            {{ $profile->subtitle ?? ($locale === 'en' ? 'Building creative digital solutions' : 'Membangun solusi digital yang kreatif') }}
        </p>
        
        {{-- CTA Buttons --}}
        <div class="flex flex-wrap justify-center gap-4 reveal">
            <a href="{{ route('portfolio') }}" class="btn-primary">
                <i class="fas fa-folder-open mr-2"></i>
                {{ $locale === 'en' ? 'View Portfolio' : 'Lihat Portfolio' }}
            </a>
            <a href="{{ route('contact') }}" class="btn-secondary">
                <i class="fas fa-paper-plane mr-2"></i>
                {{ $locale === 'en' ? 'Get in Touch' : 'Hubungi Saya' }}
            </a>
        </div>
        
        {{-- Social Links --}}
        <div class="flex justify-center gap-4 mt-8 reveal">
            @if($profile?->github_url)
            <a href="{{ $profile->github_url }}" target="_blank" class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-gray-800 dark:text-gray-300 hover:bg-primary-500 hover:text-white flex items-center justify-center text-xl transition-all hover:-translate-y-1">
                <i class="fab fa-github"></i>
            </a>
            @endif
            @if($profile?->linkedin_url)
            <a href="{{ $profile->linkedin_url }}" target="_blank" class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-gray-800 dark:text-gray-300 hover:bg-primary-500 hover:text-white flex items-center justify-center text-xl transition-all hover:-translate-y-1">
                <i class="fab fa-linkedin-in"></i>
            </a>
            @endif
            @if($profile?->instagram_url)
            <a href="{{ $profile->instagram_url }}" target="_blank" class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-gray-800 dark:text-gray-300 hover:bg-primary-500 hover:text-white flex items-center justify-center text-xl transition-all hover:-translate-y-1">
                <i class="fab fa-instagram"></i>
            </a>
            @endif
        </div>
        
        {{-- Scroll Indicator --}}
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce">
            <i class="fas fa-chevron-down text-2xl text-gray-400"></i>
        </div>
    </div>
</section>

{{-- Featured Projects Section --}}
@if($featuredProjects->count() > 0)
<section class="min-h-screen py-20 bg-gray-100/50 dark:bg-gray-900/20 flex flex-col justify-center">
    <div class="section-container">
        <div class="text-center mb-12 reveal">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                {{ $locale === 'en' ? 'Featured Projects' : 'Proyek Unggulan' }}
            </h2>
            <p class="prose-custom max-w-2xl mx-auto">
                {{ $locale === 'en' ? 'Some of my best work that I\'m proud of' : 'Beberapa karya terbaik yang saya banggakan' }}
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredProjects as $project)
            <a href="{{ route('portfolio.show', $project) }}" class="group block reveal">
                <div class="glass-card overflow-hidden shadow-lg card-hover">
                    {{-- Image --}}
                    <div class="aspect-video bg-gradient-to-br from-primary-400 to-accent-500 relative overflow-hidden">
                        @if($project->image)
                        <img src="{{ Storage::url($project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy">
                        @else
                        <div class="w-full h-full flex items-center justify-center text-white text-4xl">
                            <i class="fas fa-code"></i>
                        </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    
                    {{-- Content --}}
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2 group-hover:text-primary-500 transition-colors">
                            {{ $project->getTitle($locale) }}
                        </h3>
                        <p class="prose-custom line-clamp-2 mb-4">
                            {{ Str::limit($project->getDescription($locale), 100) }}
                        </p>
                        
                        {{-- Technologies --}}
                        @if($project->technologies)
                        <div class="flex flex-wrap gap-2">
                            @foreach(array_slice($project->technologies, 0, 3) as $tech)
                            <span class="px-3 py-1 bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 text-sm rounded-full">
                                {{ $tech }}
                            </span>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        
        <div class="text-center mt-12 reveal">
            <a href="{{ route('portfolio') }}" class="btn-secondary">
                {{ $locale === 'en' ? 'View All Projects' : 'Lihat Semua Proyek' }}
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>
@endif

{{-- Skills Section --}}
@if($skills->count() > 0)
<section class="min-h-screen py-20 flex flex-col justify-center">
    <div class="section-container">
        <div class="text-center mb-12 reveal">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                {{ $locale === 'en' ? 'Skills & Expertise' : 'Keahlian' }}
            </h2>
            <p class="prose-custom max-w-2xl mx-auto">
                {{ $locale === 'en' ? 'Technologies and tools I work with' : 'Teknologi dan alat yang saya gunakan' }}
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($skills as $category => $categorySkills)
            <div class="glass-card overflow-hidden flex flex-col h-full reveal">
                <div class="px-6 py-4 bg-gray-50/50 dark:bg-gray-800/50 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-lg font-bold text-primary-500 uppercase tracking-wider flex items-center">
                        <span class="w-1.5 h-6 bg-primary-500 rounded-full mr-3"></span>
                        {{ $category }}
                    </h3>
                </div>
                <div class="p-6 space-y-6 flex-1">
                    @foreach($categorySkills as $skill)
                    <div class="group">
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center gap-2">
                                @if($skill->icon)
                                <i class="{{ $skill->icon }} text-primary-500 w-5 text-center"></i>
                                @else
                                <span class="w-2 h-2 rounded-full bg-primary-400"></span>
                                @endif
                                <span class="font-semibold text-gray-700 dark:text-gray-300 group-hover:text-primary-500 transition-colors">{{ $skill->name }}</span>
                            </div>
                            <span class="text-xs font-bold px-2 py-0.5 bg-primary-50 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 rounded-md">{{ $skill->proficiency }}%</span>
                        </div>
                        <div class="skill-bar h-1.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                            <div class="skill-bar-fill h-full bg-gradient-to-r from-primary-500 to-accent-500 rounded-full" style="width: {{ $skill->proficiency }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Certificates Section --}}
@if($certificates->count() > 0)
<section class="min-h-screen py-20 flex flex-col justify-center bg-gray-100/30 dark:bg-gray-900/10">
    <div class="section-container">
        <div class="text-center mb-12 reveal">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                {{ $locale === 'en' ? 'Certificates' : 'Sertifikat' }}
            </h2>
            <p class="prose-custom max-w-2xl mx-auto">
                {{ $locale === 'en' ? 'My professional certifications and achievements' : 'Sertifikasi profesional dan pencapaian saya' }}
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($certificates as $cert)
            <div class="glass-card flex flex-col h-full group reveal">
                @if($cert->image)
                <div class="aspect-video w-full overflow-hidden border-b border-gray-100 dark:border-gray-800">
                    <img src="{{ Storage::url($cert->image) }}" alt="{{ $cert->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy">
                </div>
                @else
                <div class="aspect-video w-full bg-gradient-to-br from-primary-500/10 to-accent-500/10 flex items-center justify-center border-b border-gray-100 dark:border-gray-800">
                    <i class="fas fa-certificate text-4xl text-primary-500/30"></i>
                </div>
                @endif
                
                <div class="p-6 flex-1 flex flex-col">
                    <div class="flex-1">
                        <h3 class="font-bold text-lg mb-1">{{ $cert->getName($locale) }}</h3>
                        <p class="text-primary-500 font-medium text-sm mb-3">{{ $cert->issuer }}</p>
                    </div>
                    
                    @if($cert->credential_url)
                    <a href="{{ $cert->credential_url }}" target="_blank" class="text-sm font-bold text-primary-600 dark:text-primary-400 hover:text-accent-500 flex items-center mt-auto transition-colors">
                        {{ $locale === 'en' ? 'View Credential' : 'Lihat Kredensial' }}
                        <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12 reveal">
            <a href="{{ route('about') }}" class="btn-secondary">
                {{ $locale === 'en' ? 'View All Certificates' : 'Lihat Semua Sertifikat' }}
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>
@endif

{{-- CTA Section --}}
<section class="min-h-[60vh] py-20 bg-gradient-to-r from-primary-600 to-accent-600 text-white flex flex-col justify-center">
    <div class="section-container text-center reveal">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">
            {{ $locale === 'en' ? 'Let\'s Work Together' : 'Mari Bekerja Sama' }}
        </h2>
        <p class="text-lg text-white/80 max-w-2xl mx-auto mb-8">
            {{ $locale === 'en' ? 'Have a project in mind? I\'d love to hear about it.' : 'Punya proyek yang ingin dikerjakan? Hubungi saya.' }}
        </p>
        <a href="{{ route('contact') }}" class="inline-flex items-center px-8 py-4 bg-white text-primary-600 font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all">
            <i class="fas fa-envelope mr-2"></i>
            {{ $locale === 'en' ? 'Contact Me' : 'Hubungi Saya' }}
        </a>
    </div>
</section>
@endsection

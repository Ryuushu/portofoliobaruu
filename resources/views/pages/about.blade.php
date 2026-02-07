@extends('layouts.app')

@section('title', $locale === 'en' ? 'About Me' : 'Tentang Saya')

@section('content')
<section class="pt-32 pb-20">
    <div class="section-container">
        {{-- Header --}}
        <div class="text-center mb-16 reveal">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                <span class="gradient-text">{{ $locale === 'en' ? 'About Me' : 'Tentang Saya' }}</span>
            </h1>
            <p class="prose-custom max-w-2xl mx-auto">
                {{ $locale === 'en' ? 'Get to know me better' : 'Kenali saya lebih dekat' }}
            </p>
        </div>
        
        {{-- Bio Section --}}
        <div class="grid lg:grid-cols-2 gap-12 items-center mb-20">
            {{-- Avatar --}}
            <div class="reveal">
                <div class="relative">
                    @if($profile?->avatar)
                    <div class="aspect-square max-w-md mx-auto rounded-2xl overflow-hidden shadow-xl">
                        <img src="{{ Storage::url($profile->avatar) }}" alt="{{ $profile->name }}" class="w-full h-full object-cover" loading="lazy">
                    </div>
                    @else
                    <div class="aspect-square max-w-md mx-auto rounded-2xl bg-gradient-to-br from-primary-400 to-accent-500 flex items-center justify-center text-white text-9xl font-bold shadow-xl">
                        {{ substr($profile->name ?? 'P', 0, 1) }}
                    </div>
                    @endif
                    
                    {{-- Decorative Elements --}}
                    <div class="absolute -top-4 -left-4 w-24 h-24 bg-primary-500/20 rounded-full blur-xl"></div>
                    <div class="absolute -bottom-4 -right-4 w-32 h-32 bg-accent-500/20 rounded-full blur-xl"></div>
                </div>
            </div>
            
            {{-- Bio Text --}}
            <div class="reveal">
                <h2 class="text-2xl font-bold mb-2">{{ $profile->name ?? 'Your Name' }}</h2>
                <p class="text-primary-500 font-medium mb-4">{{ $profile->title ?? 'Developer' }}</p>
                
                @if($profile?->location)
                <p class="prose-custom mb-4 font-medium">
                    <i class="fas fa-map-marker-alt mr-2 text-primary-500"></i>{{ $profile->location }}
                </p>
                @endif
                
                <div class="prose-custom prose-lg mb-6">
                    {!! nl2br(e($profile->getBio($locale) ?? ($locale === 'en' ? 'A passionate developer creating amazing things.' : 'Seorang developer yang bersemangat menciptakan hal-hal menakjubkan.'))) !!}
                </div>
                
                {{-- Contact Info --}}
                <div class="flex flex-wrap gap-4 mb-6">
                    @if($profile?->email)
                    <a href="mailto:{{ $profile->email }}" class="inline-flex items-center prose-custom hover:text-primary-500 transition-colors">
                        <i class="fas fa-envelope mr-2"></i>{{ $profile->email }}
                    </a>
                    @endif
                </div>
                
                {{-- Resume Button --}}
                @if($profile?->resume)
                <a href="{{ Storage::url($profile->resume) }}" target="_blank" class="btn-primary inline-flex">
                    <i class="fas fa-download mr-2"></i>
                    {{ $locale === 'en' ? 'Download Resume' : 'Unduh CV' }}
                </a>
                @endif
            </div>
        </div>
        
        {{-- Skills Section --}}
        @if($skills->count() > 0)
        <div class="mb-20 reveal">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-12">
                {{ $locale === 'en' ? 'My Skills' : 'Keahlian Saya' }}
            </h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($skills as $category => $categorySkills)
                <div class="glass-card p-6">
                    <h3 class="text-lg font-bold text-primary-500 mb-4 flex items-center">
                        <span class="w-2 h-2 bg-primary-500 rounded-full mr-3"></span>
                        {{ $category }}
                    </h3>
                    <div class="space-y-4">
                        @foreach($categorySkills as $skill)
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="font-medium">{{ $skill->name }}</span>
                                <span class="text-sm prose-custom">{{ $skill->proficiency }}%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-bar-fill" style="width: {{ $skill->proficiency }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        
        {{-- Experience Timeline --}}
        @if($workExperiences->count() > 0 || $educationExperiences->count() > 0)
        <div class="reveal">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-12">
                {{ $locale === 'en' ? 'Experience & Education' : 'Pengalaman & Pendidikan' }}
            </h2>
            
            <div class="grid md:grid-cols-2 gap-12">
                {{-- Work Experience --}}
                @if($workExperiences->count() > 0)
                <div>
                    <h3 class="text-xl font-bold mb-6 flex items-center">
                        <i class="fas fa-briefcase text-primary-500 mr-3"></i>
                        {{ $locale === 'en' ? 'Work Experience' : 'Pengalaman Kerja' }}
                    </h3>
                    
                    <div class="relative border-l-2 border-primary-200 dark:border-primary-900/50 pl-6 space-y-8">
                        @foreach($workExperiences as $exp)
                        <div class="relative">
                            <div class="absolute -left-8 top-0 w-4 h-4 bg-primary-500 rounded-full border-4 border-gray-50 dark:border-gray-950"></div>
                            <div class="glass-card p-5">
                                <h4 class="font-bold">{{ $exp->getTitle($locale) }}</h4>
                                <p class="text-primary-500 font-medium">{{ $exp->company }}</p>
                                <p class="text-sm prose-custom mb-2">
                                    <i class="fas fa-calendar mr-1"></i>{{ $exp->getDuration($locale) }}
                                    @if($exp->is_current)
                                    <span class="ml-2 px-2 py-0.5 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 text-xs rounded-full">
                                        {{ $locale === 'en' ? 'Current' : 'Saat Ini' }}
                                    </span>
                                    @endif
                                </p>
                                @if($exp->description)
                                <p class="prose-custom text-sm">
                                    {{ $exp->getDescription($locale) }}
                                </p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                {{-- Education --}}
                @if($educationExperiences->count() > 0)
                <div>
                    <h3 class="text-xl font-bold mb-6 flex items-center">
                        <i class="fas fa-graduation-cap text-accent-500 mr-3"></i>
                        {{ $locale === 'en' ? 'Education' : 'Pendidikan' }}
                    </h3>
                    
                    <div class="relative border-l-2 border-accent-200 dark:border-accent-900/50 pl-6 space-y-8">
                        @foreach($educationExperiences as $exp)
                        <div class="relative">
                            <div class="absolute -left-8 top-0 w-4 h-4 bg-accent-500 rounded-full border-4 border-gray-50 dark:border-gray-950"></div>
                            <div class="glass-card p-5">
                                <h4 class="font-bold">{{ $exp->getTitle($locale) }}</h4>
                                <p class="text-accent-500 font-medium">{{ $exp->company }}</p>
                                <p class="text-sm prose-custom mb-2">
                                    <i class="fas fa-calendar mr-1"></i>{{ $exp->getDuration($locale) }}
                                </p>
                                @if($exp->description)
                                <p class="prose-custom text-sm">
                                    {{ $exp->getDescription($locale) }}
                                </p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif
        
        {{-- Certificates Section --}}
        @if($certificates->count() > 0)
        <div class="reveal mt-20">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-12">
                {{ $locale === 'en' ? 'Certificates' : 'Sertifikat' }}
            </h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($certificates as $cert)
                <div class="glass-card flex flex-col h-full group">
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
                            
                            <div class="space-y-1 mb-4">
                                <p class="text-xs prose-custom flex items-center">
                                    <i class="fas fa-calendar-alt w-4"></i>
                                    {{ $locale === 'en' ? 'Issued' : 'Diterbitkan' }}: {{ $cert->issue_date->format('M Y') }}
                                </p>
                                @if($cert->credential_id)
                                <p class="text-xs prose-custom flex items-center">
                                    <i class="fas fa-id-badge w-4"></i>
                                    ID: {{ $cert->credential_id }}
                                </p>
                                @endif
                            </div>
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
        </div>
        @endif
    </div>
</section>
@endsection

@extends('layouts.app')

@section('title', $project->getTitle($locale))

@section('content')
<article class="pt-24 pb-20">
    <div class="section-container">
        {{-- Back Link --}}
        <a href="{{ route('portfolio') }}" class="inline-flex items-center text-gray-600 hover:text-primary-500 mb-8 reveal">
            <i class="fas fa-arrow-left mr-2"></i>
            {{ $locale === 'en' ? 'Back to Portfolio' : 'Kembali ke Portfolio' }}
        </a>
        
        {{-- Project Header --}}
        <div class="grid lg:grid-cols-2 gap-12 mb-12">
            {{-- Image --}}
            <div class="reveal">
                <div class="aspect-video bg-gradient-to-br from-primary-400 to-accent-500 rounded-2xl overflow-hidden shadow-xl">
                    @if($project->image)
                    <img src="{{ Storage::url($project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-white text-6xl">
                        <i class="fas fa-code"></i>
                    </div>
                    @endif
                </div>
            </div>
            
            {{-- Info --}}
            <div class="reveal">
                {{-- Category Badge --}}
                @if($project->category)
                <span class="inline-block px-4 py-2 bg-primary-100 text-primary-600 font-medium rounded-full mb-4">
                    {{ $project->category }}
                </span>
                @endif
                
                <h1 class="text-3xl md:text-4xl font-bold mb-4">
                    {{ $project->getTitle($locale) }}
                </h1>
                
                {{-- Date --}}
                @if($project->project_date)
                <p class="text-gray-600 mb-4">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    {{ $project->project_date->format('F Y') }}
                </p>
                @endif
                
                {{-- Technologies --}}
                @if($project->technologies)
                <div class="mb-6">
                    <h4 class="font-semibold mb-3">{{ $locale === 'en' ? 'Technologies Used' : 'Teknologi yang Digunakan' }}</h4>
                    <div class="flex flex-wrap gap-2">
                        @foreach($project->technologies as $tech)
                        <span class="px-4 py-2 bg-gray-100 rounded-lg">
                            {{ $tech }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
                
                {{-- Links --}}
                <div class="flex flex-wrap gap-4">
                    @if($project->url)
                    <a href="{{ $project->url }}" target="_blank" class="btn-primary">
                        <i class="fas fa-external-link-alt mr-2"></i>
                        {{ $locale === 'en' ? 'Live Demo' : 'Lihat Demo' }}
                    </a>
                    @endif
                    @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" class="btn-secondary">
                        <i class="fab fa-github mr-2"></i>
                        GitHub
                    </a>
                    @endif
                </div>
            </div>
        </div>
        
        {{-- Description --}}
        <div class="max-w-4xl reveal">
            <h2 class="text-2xl font-bold mb-4">{{ $locale === 'en' ? 'About This Project' : 'Tentang Proyek Ini' }}</h2>
            <div class="prose prose-lg max-w-none">
                {!! nl2br(e($project->getDescription($locale))) !!}
            </div>
        </div>
        
        {{-- Gallery --}}
        @if($project->gallery && count($project->gallery) > 0)
        <div class="mt-12 reveal">
            <h2 class="text-2xl font-bold mb-6">{{ $locale === 'en' ? 'Gallery' : 'Galeri' }}</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($project->gallery as $image)
                <div class="aspect-video rounded-xl overflow-hidden bg-gray-100">
                    <img src="{{ Storage::url($image) }}" alt="Gallery" class="w-full h-full object-cover hover:scale-105 transition-transform cursor-pointer">
                </div>
                @endforeach
            </div>
        </div>
        @endif
        
        {{-- Related Projects --}}
        @if($relatedProjects->count() > 0)
        <div class="mt-20 reveal">
            <h2 class="text-2xl font-bold mb-8">{{ $locale === 'en' ? 'Related Projects' : 'Proyek Terkait' }}</h2>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($relatedProjects as $related)
                <a href="{{ route('portfolio.show', $related) }}" class="group block">
                    <div class="bg-white rounded-xl overflow-hidden shadow-lg card-hover">
                        <div class="aspect-video bg-gradient-to-br from-primary-400 to-accent-500 relative overflow-hidden">
                            @if($related->image)
                            <img src="{{ Storage::url($related->image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                            <div class="w-full h-full flex items-center justify-center text-white text-3xl">
                                <i class="fas fa-code"></i>
                            </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold group-hover:text-primary-500 transition-colors">
                                {{ $related->getTitle($locale) }}
                            </h3>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</article>
@endsection

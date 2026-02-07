@extends('layouts.app')

@section('title', 'Portfolio')

@section('content')
<section class="pt-32 pb-20">
    <div class="section-container">
        {{-- Header --}}
        <div class="text-center mb-12 reveal">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                <span class="gradient-text">Portfolio</span>
            </h1>
            <p class="prose-custom max-w-2xl mx-auto">
                {{ $locale === 'en' ? 'Explore my latest projects and creative work' : 'Jelajahi proyek-proyek terbaru dan karya kreatif saya' }}
            </p>
        </div>
        
        {{-- Category Filter --}}
        @if($categories->count() > 0)
        <div class="flex flex-wrap justify-center gap-3 mb-12 reveal">
            <a href="{{ route('portfolio') }}" 
               class="px-4 py-2 rounded-full font-medium transition-all {{ !$category ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-200' }}">
                {{ $locale === 'en' ? 'All' : 'Semua' }}
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('portfolio', ['category' => $cat]) }}" 
               class="px-4 py-2 rounded-full font-medium transition-all {{ $category === $cat ? 'bg-primary-500 text-white' : 'bg-gray-100 dark:bg-gray-800 dark:text-gray-300 hover:bg-gray-200' }}">
                {{ $cat }}
            </a>
            @endforeach
        </div>
        @endif
        
        {{-- Projects Grid --}}
        @if($projects->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($projects as $project)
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
                        
                        {{-- Featured Badge --}}
                        @if($project->is_featured)
                        <div class="absolute top-4 left-4 px-3 py-1 bg-yellow-500 text-white text-sm font-medium rounded-full">
                            <i class="fas fa-star mr-1"></i> Featured
                        </div>
                        @endif
                        
                        {{-- Overlay --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-6">
                            <span class="text-white font-medium">
                                {{ $locale === 'en' ? 'View Project' : 'Lihat Proyek' }} <i class="fas fa-arrow-right ml-2"></i>
                            </span>
                        </div>
                    </div>
                    
                    {{-- Content --}}
                    <div class="p-6">
                        {{-- Category --}}
                        @if($project->category)
                        <span class="text-sm text-primary-500 font-medium">{{ $project->category }}</span>
                        @endif
                        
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
                            <span class="px-3 py-1 bg-gray-100 dark:bg-gray-800 dark:text-gray-400 text-sm rounded-full">
                                {{ $tech }}
                            </span>
                            @endforeach
                            @if(count($project->technologies) > 3)
                            <span class="px-3 py-1 bg-gray-100 dark:bg-gray-800 dark:text-gray-400 text-sm rounded-full">
                                +{{ count($project->technologies) - 3 }}
                            </span>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        
        {{-- Pagination --}}
        <div class="mt-12">
            {{ $projects->appends(['category' => $category])->links() }}
        </div>
        @else
        <div class="text-center py-20 reveal">
            <div class="text-6xl text-gray-300 mb-4">
                <i class="fas fa-folder-open"></i>
            </div>
            <h3 class="text-xl font-semibold mb-2">{{ $locale === 'en' ? 'No projects yet' : 'Belum ada proyek' }}</h3>
            <p class="text-gray-500">{{ $locale === 'en' ? 'Check back later for updates' : 'Kembali lagi nanti untuk update' }}</p>
        </div>
        @endif
    </div>
</section>
@endsection

@extends('layouts.app')

@section('title', $locale === 'en' ? 'Contact' : 'Kontak')

@section('content')
<section class="pt-32 pb-20">
    <div class="section-container">
        {{-- Header --}}
        <div class="text-center mb-16 reveal">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                <span class="gradient-text">{{ $locale === 'en' ? 'Get in Touch' : 'Hubungi Saya' }}</span>
            </h1>
            <p class="prose-custom max-w-2xl mx-auto">
                {{ $locale === 'en' ? 'Have a question or want to work together? Feel free to reach out!' : 'Punya pertanyaan atau ingin bekerja sama? Jangan ragu untuk menghubungi!' }}
            </p>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-12 max-w-6xl mx-auto">
            {{-- Contact Form --}}
            <div class="reveal">
                <div class="glass-card p-8">
                    <h2 class="text-2xl font-bold mb-6 dark:text-white">{{ $locale === 'en' ? 'Send a Message' : 'Kirim Pesan' }}</h2>
                    
                    @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl">
                        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                    </div>
                    @endif
                    
                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-medium mb-2">{{ $locale === 'en' ? 'Name' : 'Nama' }} *</label>
                            <input type="text" name="name" value="{{ old('name') }}" 
                                   class="input-field @error('name') border-red-500 @enderror" 
                                   placeholder="{{ $locale === 'en' ? 'Your name' : 'Nama Anda' }}" required>
                            @error('name')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-2">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" 
                                   class="input-field @error('email') border-red-500 @enderror" 
                                   placeholder="name@example.com" required>
                            @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-2">{{ $locale === 'en' ? 'Subject' : 'Subjek' }}</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" 
                                   class="input-field" 
                                   placeholder="{{ $locale === 'en' ? 'What is this about?' : 'Perihal apa?' }}">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-2">{{ $locale === 'en' ? 'Message' : 'Pesan' }} *</label>
                            <textarea name="message" rows="5" 
                                      class="input-field @error('message') border-red-500 @enderror" 
                                      placeholder="{{ $locale === 'en' ? 'Your message...' : 'Pesan Anda...' }}" required>{{ old('message') }}</textarea>
                            @error('message')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn-primary w-full">
                            <i class="fas fa-paper-plane mr-2"></i>
                            {{ $locale === 'en' ? 'Send Message' : 'Kirim Pesan' }}
                        </button>
                    </form>
                </div>
            </div>
            
            {{-- Contact Info --}}
            <div class="reveal">
                <div class="space-y-8">
                    {{-- Info Cards --}}
                    @if($profile?->email)
                    <div class="glass-card p-6 flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-primary-100 dark:bg-primary-900/30 text-primary-500 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h3 class="font-bold mb-1 dark:text-white">Email</h3>
                            <a href="mailto:{{ $profile->email }}" class="prose-custom hover:text-primary-500 transition-colors">
                                {{ $profile->email }}
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    @if($profile?->phone)
                    <div class="glass-card p-6 flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-accent-100 dark:bg-accent-900/30 text-accent-500 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h3 class="font-bold mb-1 dark:text-white">{{ $locale === 'en' ? 'Phone' : 'Telepon' }}</h3>
                            <a href="tel:{{ $profile->phone }}" class="prose-custom hover:text-primary-500 transition-colors">
                                {{ $profile->phone }}
                            </a>
                        </div>
                    </div>
                    @endif
                    
                    @if($profile?->location)
                    <div class="glass-card p-6 flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-green-100 dark:bg-green-900/30 text-green-500 flex items-center justify-center text-xl flex-shrink-0">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h3 class="font-bold mb-1 dark:text-white">{{ $locale === 'en' ? 'Location' : 'Lokasi' }}</h3>
                            <p class="prose-custom">{{ $profile->location }}</p>
                        </div>
                    </div>
                    @endif
                    
                    {{-- Social Links --}}
                    <div class="glass-card p-6">
                        <h3 class="font-bold mb-4 dark:text-white">{{ $locale === 'en' ? 'Follow Me' : 'Ikuti Saya' }}</h3>
                        <div class="flex gap-4">
                            @if($profile?->github_url)
                            <a href="{{ $profile->github_url }}" target="_blank" class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-gray-800 dark:text-gray-300 hover:bg-primary-500 hover:text-white flex items-center justify-center text-xl transition-all">
                                <i class="fab fa-github"></i>
                            </a>
                            @endif
                            @if($profile?->linkedin_url)
                            <a href="{{ $profile->linkedin_url }}" target="_blank" class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-gray-800 dark:text-gray-300 hover:bg-primary-500 hover:text-white flex items-center justify-center text-xl transition-all">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            @endif
                            @if($profile?->instagram_url)
                            <a href="{{ $profile->instagram_url }}" target="_blank" class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-gray-800 dark:text-gray-300 hover:bg-primary-500 hover:text-white flex items-center justify-center text-xl transition-all">
                                <i class="fab fa-instagram"></i>
                            </a>
                            @endif
                            @if($profile?->twitter_url)
                            <a href="{{ $profile->twitter_url }}" target="_blank" class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-gray-800 dark:text-gray-300 hover:bg-primary-500 hover:text-white flex items-center justify-center text-xl transition-all">
                                <i class="fab fa-twitter"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

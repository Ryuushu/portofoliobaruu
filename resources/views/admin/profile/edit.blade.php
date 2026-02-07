@extends('layouts.admin')
@section('title', 'Edit Profile')
@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold">Edit Profile</h1>
    <p class="text-gray-600">Kelola informasi profil Anda</p>
</div>

<form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="max-w-4xl">
    @csrf @method('PUT')
    
    <div class="space-y-6">
        {{-- Personal Info --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg">
            <h2 class="text-lg font-bold mb-6">Informasi Pribadi</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Nama *</label>
                    <input type="text" name="name" value="{{ old('name', $profile->name) }}" class="input-field" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Title</label>
                    <input type="text" name="title" value="{{ old('title', $profile->title) }}" class="input-field" placeholder="Full Stack Developer">
                </div>
            </div>
            
            <div class="mt-4">
                <label class="block text-sm font-medium mb-2">Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $profile->subtitle) }}" class="input-field" placeholder="Building amazing things...">
            </div>
            
            <div class="grid md:grid-cols-2 gap-6 mt-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Bio (Indonesia)</label>
                    <textarea name="bio" rows="4" class="input-field">{{ old('bio', $profile->bio) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Bio (English)</label>
                    <textarea name="bio_en" rows="4" class="input-field">{{ old('bio_en', $profile->bio_en) }}</textarea>
                </div>
            </div>
        </div>
        
        {{-- Contact Info --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg">
            <h2 class="text-lg font-bold mb-6">Kontak</h2>
            
            <div class="grid md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $profile->email) }}" class="input-field">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="input-field">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Location</label>
                    <input type="text" name="location" value="{{ old('location', $profile->location) }}" class="input-field" placeholder="Jakarta, Indonesia">
                </div>
            </div>
        </div>
        
        {{-- Social Links --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg">
            <h2 class="text-lg font-bold mb-6">Social Links</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2"><i class="fab fa-github mr-2"></i>GitHub</label>
                    <input type="url" name="github_url" value="{{ old('github_url', $profile->github_url) }}" class="input-field" placeholder="https://github.com/...">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2"><i class="fab fa-linkedin mr-2"></i>LinkedIn</label>
                    <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}" class="input-field" placeholder="https://linkedin.com/in/...">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2"><i class="fab fa-instagram mr-2"></i>Instagram</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $profile->instagram_url) }}" class="input-field" placeholder="https://instagram.com/...">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2"><i class="fab fa-twitter mr-2"></i>Twitter</label>
                    <input type="url" name="twitter_url" value="{{ old('twitter_url', $profile->twitter_url) }}" class="input-field" placeholder="https://twitter.com/...">
                </div>
            </div>
        </div>
        
        {{-- Files --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg">
            <h2 class="text-lg font-bold mb-6">Files</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Avatar</label>
                    @if($profile->avatar)
                    <img src="{{ Storage::url($profile->avatar) }}" class="w-20 h-20 rounded-xl object-cover mb-2">
                    @endif
                    <input type="file" name="avatar" accept="image/*" class="input-field">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Resume (PDF)</label>
                    @if($profile->resume)
                    <a href="{{ Storage::url($profile->resume) }}" target="_blank" class="text-primary-500 hover:underline mb-2 block"><i class="fas fa-file-pdf mr-2"></i>View Current</a>
                    @endif
                    <input type="file" name="resume" accept=".pdf" class="input-field">
                </div>
            </div>
        </div>
        
        <button type="submit" class="btn-primary"><i class="fas fa-save mr-2"></i>Simpan</button>
    </div>
</form>
@endsection

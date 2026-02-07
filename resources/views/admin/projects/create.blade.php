@extends('layouts.admin')

@section('title', 'Tambah Project')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.projects.index') }}" class="text-gray-600 hover:text-primary-500 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
    <h1 class="text-3xl font-bold">Tambah Project</h1>
</div>

<form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="max-w-4xl">
    @csrf
    
    <div class="bg-white rounded-2xl p-6 shadow-lg space-y-6">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Judul (Indonesia) *</label>
                <input type="text" name="title" value="{{ old('title') }}" class="input-field" required>
                @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2">Title (English)</label>
                <input type="text" name="title_en" value="{{ old('title_en') }}" class="input-field">
            </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Deskripsi (Indonesia) *</label>
                <textarea name="description" rows="5" class="input-field" required>{{ old('description') }}</textarea>
                @error('description')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2">Description (English)</label>
                <textarea name="description_en" rows="5" class="input-field">{{ old('description_en') }}</textarea>
            </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Kategori</label>
                <input type="text" name="category" value="{{ old('category') }}" class="input-field" placeholder="Web, Mobile, Design...">
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Project</label>
                <input type="date" name="project_date" value="{{ old('project_date') }}" class="input-field">
            </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">URL Demo</label>
                <input type="url" name="url" value="{{ old('url') }}" class="input-field" placeholder="https://...">
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2">GitHub URL</label>
                <input type="url" name="github_url" value="{{ old('github_url') }}" class="input-field" placeholder="https://github.com/...">
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-medium mb-2">Teknologi (pisahkan dengan koma)</label>
            <input type="text" name="technologies" value="{{ old('technologies') }}" class="input-field" placeholder="Laravel, Vue.js, Tailwind CSS">
        </div>
        
        <div>
            <label class="block text-sm font-medium mb-2">Gambar</label>
            <input type="file" name="image" accept="image/*" class="input-field">
            <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG. Max 2MB</p>
        </div>
        
        <div class="flex gap-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded">
                <span>Featured Project</span>
            </label>
            
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded">
                <span>Active</span>
            </label>
        </div>
        
        <div class="flex gap-4">
            <button type="submit" class="btn-primary">
                <i class="fas fa-save mr-2"></i>Simpan
            </button>
            <a href="{{ route('admin.projects.index') }}" class="btn-secondary">Batal</a>
        </div>
    </div>
</form>
@endsection

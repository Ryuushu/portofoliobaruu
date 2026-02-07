@extends('layouts.admin')
@section('title', 'Edit Skill')
@section('content')
<div class="mb-8">
    <a href="{{ route('admin.skills.index') }}" class="text-gray-600 hover:text-primary-500 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
    <h1 class="text-3xl font-bold">Edit Skill</h1>
</div>

<form action="{{ route('admin.skills.update', $skill) }}" method="POST" class="max-w-2xl">
    @csrf
    @method('PUT')
    <div class="bg-white rounded-2xl p-6 shadow-lg space-y-6">
        <div>
            <label class="block text-sm font-medium mb-2">Nama Skill *</label>
            <input type="text" name="name" value="{{ old('name', $skill->name) }}" class="input-field" required>
        </div>
        
        <div>
            <label class="block text-sm font-medium mb-2">Kategori *</label>
            <input type="text" name="category" value="{{ old('category', $skill->category) }}" class="input-field" required>
        </div>
        
        <div>
            <label class="block text-sm font-medium mb-2">Proficiency (0-100) *</label>
            <input type="range" name="proficiency" value="{{ old('proficiency', $skill->proficiency) }}" min="0" max="100" class="w-full" oninput="document.getElementById('prof-val').textContent=this.value+'%'">
            <span id="prof-val" class="text-sm text-gray-500">{{ $skill->proficiency }}%</span>
        </div>
        
        <div>
            <label class="block text-sm font-medium mb-2">Icon</label>
            <input type="text" name="icon" value="{{ old('icon', $skill->icon) }}" class="input-field">
        </div>
        
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $skill->is_active) ? 'checked' : '' }} class="rounded">
            <span>Active</span>
        </label>
        
        <div class="flex gap-4">
            <button type="submit" class="btn-primary"><i class="fas fa-save mr-2"></i>Update</button>
            <a href="{{ route('admin.skills.index') }}" class="btn-secondary">Batal</a>
        </div>
    </div>
</form>
@endsection

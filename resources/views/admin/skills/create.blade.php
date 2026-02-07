@extends('layouts.admin')
@section('title', 'Tambah Skill')
@section('content')
<div class="mb-8">
    <a href="{{ route('admin.skills.index') }}" class="text-gray-600 hover:text-primary-500 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
    <h1 class="text-3xl font-bold">Tambah Skill</h1>
</div>

<form action="{{ route('admin.skills.store') }}" method="POST" class="max-w-2xl">
    @csrf
    <div class="bg-white rounded-2xl p-6 shadow-lg space-y-6">
        <div>
            <label class="block text-sm font-medium mb-2">Nama Skill *</label>
            <input type="text" name="name" value="{{ old('name') }}" class="input-field" required placeholder="PHP, JavaScript, Figma...">
        </div>
        
        <div>
            <label class="block text-sm font-medium mb-2">Kategori *</label>
            <input type="text" name="category" value="{{ old('category') }}" class="input-field" required placeholder="Frontend, Backend, Design...">
            @if($categories->count())
            <div class="flex gap-2 mt-2">
                @foreach($categories as $cat)
                <button type="button" onclick="document.querySelector('[name=category]').value='{{ $cat }}'" class="px-3 py-1 bg-gray-100 rounded-full text-sm hover:bg-primary-100">{{ $cat }}</button>
                @endforeach
            </div>
            @endif
        </div>
        
        <div>
            <label class="block text-sm font-medium mb-2">Proficiency (0-100) *</label>
            <input type="range" name="proficiency" value="{{ old('proficiency', 80) }}" min="0" max="100" class="w-full" oninput="document.getElementById('prof-val').textContent=this.value+'%'">
            <span id="prof-val" class="text-sm text-gray-500">80%</span>
        </div>
        
        <div>
            <label class="block text-sm font-medium mb-2">Icon (Font Awesome class)</label>
            <input type="text" name="icon" value="{{ old('icon') }}" class="input-field" placeholder="fab fa-php">
        </div>
        
        <div class="flex gap-4">
            <button type="submit" class="btn-primary"><i class="fas fa-save mr-2"></i>Simpan</button>
            <a href="{{ route('admin.skills.index') }}" class="btn-secondary">Batal</a>
        </div>
    </div>
</form>
@endsection

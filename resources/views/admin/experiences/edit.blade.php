@extends('layouts.admin')
@section('title', 'Edit Experience')
@section('content')
<div class="mb-8">
    <a href="{{ route('admin.experiences.index') }}" class="text-gray-600 hover:text-primary-500 mb-2 inline-block"><i class="fas fa-arrow-left mr-2"></i>Kembali</a>
    <h1 class="text-3xl font-bold">Edit Experience</h1>
</div>

<form action="{{ route('admin.experiences.update', $experience) }}" method="POST" class="max-w-3xl">
    @csrf @method('PUT')
    <div class="bg-white rounded-2xl p-6 shadow-lg space-y-6">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Judul (Indonesia) *</label>
                <input type="text" name="title" value="{{ old('title', $experience->title) }}" class="input-field" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Title (English)</label>
                <input type="text" name="title_en" value="{{ old('title_en', $experience->title_en) }}" class="input-field">
            </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Perusahaan/Institusi *</label>
                <input type="text" name="company" value="{{ old('company', $experience->company) }}" class="input-field" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $experience->location) }}" class="input-field">
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-medium mb-2">Tipe *</label>
            <select name="type" class="input-field" required>
                <option value="work" {{ old('type', $experience->type) === 'work' ? 'selected' : '' }}>Work</option>
                <option value="education" {{ old('type', $experience->type) === 'education' ? 'selected' : '' }}>Education</option>
                <option value="certification" {{ old('type', $experience->type) === 'certification' ? 'selected' : '' }}>Certification</option>
                <option value="volunteer" {{ old('type', $experience->type) === 'volunteer' ? 'selected' : '' }}>Volunteer</option>
            </select>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Mulai *</label>
                <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $experience->start_date->format('Y-m-d')) }}" class="input-field" required>
            </div>
            <div id="end_date_container">
                <label class="block text-sm font-medium mb-2">Tanggal Selesai</label>
                <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $experience->end_date?->format('Y-m-d')) }}" class="input-field" {{ old('is_current', $experience->is_current) ? 'disabled' : '' }}>
            </div>
        </div>
        
        <label class="flex items-center gap-2 cursor-pointer w-fit">
            <input type="checkbox" name="is_current" id="is_current" value="1" {{ old('is_current', $experience->is_current) ? 'checked' : '' }} class="rounded text-primary-500 focus:ring-primary-500">
            <span class="text-sm font-medium text-gray-700">Masih berlangsung (Sampai Sekarang)</span>
        </label>
        
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const isCurrentCheckbox = document.getElementById('is_current');
                const endDateInput = document.getElementById('end_date');
                
                function toggleEndDate() {
                    if (isCurrentCheckbox.checked) {
                        endDateInput.disabled = true;
                        endDateInput.value = '';
                        endDateInput.classList.add('opacity-50', 'bg-gray-50');
                    } else {
                        endDateInput.disabled = false;
                        endDateInput.classList.remove('opacity-50', 'bg-gray-50');
                    }
                }
                
                isCurrentCheckbox.addEventListener('change', toggleEndDate);
                toggleEndDate(); // Initial state
            });
        </script>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">Deskripsi (Indonesia)</label>
                <textarea name="description" rows="4" class="input-field">{{ old('description', $experience->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Description (English)</label>
                <textarea name="description_en" rows="4" class="input-field">{{ old('description_en', $experience->description_en) }}</textarea>
            </div>
        </div>
        
        <div class="flex gap-4">
            <button type="submit" class="btn-primary"><i class="fas fa-save mr-2"></i>Update</button>
            <a href="{{ route('admin.experiences.index') }}" class="btn-secondary">Batal</a>
        </div>
    </div>
</form>
@endsection

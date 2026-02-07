@extends('layouts.admin')
@section('title', 'Edit Sertifikat')
@section('content')
<div class="mb-8">
    <a href="{{ route('admin.certificates.index') }}" class="text-gray-600 hover:text-primary-500 mb-2 inline-block">
        <i class="fas fa-arrow-left mr-2"></i>Kembali
    </a>
    <h1 class="text-3xl font-bold">Edit Sertifikat</h1>
</div>

<form action="{{ route('admin.certificates.update', $certificate) }}" method="POST" enctype="multipart/form-data" class="max-w-4xl">
    @csrf @method('PUT')
    <div class="bg-white rounded-2xl p-6 shadow-lg space-y-6">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Nama Sertifikat (Indonesia) *</label>
                <input type="text" name="name" value="{{ old('name', $certificate->name) }}" class="input-field" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Name (English)</label>
                <input type="text" name="name_en" value="{{ old('name_en', $certificate->name_en) }}" class="input-field">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2 text-gray-700">Lembaga Penerbit *</label>
            <input type="text" name="issuer" value="{{ old('issuer', $certificate->issuer) }}" class="input-field" required>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Tanggal Terbit *</label>
                <input type="date" name="issue_date" value="{{ old('issue_date', $certificate->issue_date->format('Y-m-d')) }}" class="input-field" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Tanggal Kadaluarsa (Opsional)</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date', $certificate->expiry_date?->format('Y-m-d')) }}" class="input-field">
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">ID Kredensial (Opsional)</label>
                <input type="text" name="credential_id" value="{{ old('credential_id', $certificate->credential_id) }}" class="input-field">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">URL Kredensial (Opsional)</label>
                <input type="url" name="credential_url" value="{{ old('credential_url', $certificate->credential_url) }}" class="input-field">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2 text-gray-700">Gambar/File Sertifikat (Opsional)</label>
            @if($certificate->image)
            <div class="mb-4">
                <img src="{{ Storage::url($certificate->image) }}" alt="Preview" class="w-48 rounded-lg shadow-sm border">
            </div>
            @endif
            <div class="mt-2 flex items-center gap-4">
                <input type="file" name="image" class="block w-full text-sm text-gray-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-xl file:border-0
                    file:text-sm file:font-semibold
                    file:bg-primary-50 file:text-primary-700
                    hover:file:bg-primary-100 transition-all">
                <p class="text-xs text-gray-500">Ganti file (Max: 2MB)</p>
            </div>
        </div>

        <label class="flex items-center gap-2 cursor-pointer w-fit">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $certificate->is_active) ? 'checked' : '' }} class="rounded text-primary-500 focus:ring-primary-500">
            <span class="text-sm font-medium text-gray-700">Tampilkan di public</span>
        </label>

        <div class="flex gap-4 pt-4 border-t border-gray-100">
            <button type="submit" class="btn-primary">
                <i class="fas fa-save mr-2"></i>Update
            </button>
            <a href="{{ route('admin.certificates.index') }}" class="btn-secondary">
                Batal
            </a>
        </div>
    </div>
</form>
@endsection

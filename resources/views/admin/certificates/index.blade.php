@extends('layouts.admin')
@section('title', 'Certificates')
@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold">Certificates</h1>
    <a href="{{ route('admin.certificates.create') }}" class="btn-primary">
        <i class="fas fa-plus mr-2"></i>Tambah Sertifikat
    </a>
</div>

<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4 font-semibold text-gray-600">Nama</th>
                <th class="px-6 py-4 font-semibold text-gray-600">Penerbit</th>
                <th class="px-6 py-4 font-semibold text-gray-600">Tanggal Terbit</th>
                <th class="px-6 py-4 font-semibold text-gray-600">Status</th>
                <th class="px-6 py-4 font-semibold text-gray-600">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($certificates as $cert)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4">
                    <div class="font-medium text-gray-900">{{ $cert->name }}</div>
                    @if($cert->name_en)
                    <div class="text-xs text-gray-500">{{ $cert->name_en }}</div>
                    @endif
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $cert->issuer }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $cert->issue_date->format('M Y') }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $cert->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $cert->is_active ? 'Aktif' : 'Non-aktif' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.certificates.edit', $cert) }}" class="text-blue-500 hover:text-blue-700 transition-colors" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.certificates.destroy', $cert) }}" method="POST" onsubmit="return confirm('Hapus sertifikat ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 transition-colors" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                    <div class="text-4xl mb-4"><i class="fas fa-certificate opacity-20"></i></div>
                    Belum ada sertifikat.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $certificates->links() }}
</div>
@endsection

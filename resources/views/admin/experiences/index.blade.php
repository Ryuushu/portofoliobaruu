@extends('layouts.admin')
@section('title', 'Experiences')
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold">Experiences</h1>
        <p class="text-gray-600">Kelola pengalaman kerja & pendidikan</p>
    </div>
    <a href="{{ route('admin.experiences.create') }}" class="btn-primary">
        <i class="fas fa-plus mr-2"></i>Tambah
    </a>
</div>

<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-4 text-left text-sm font-semibold">Title</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Company</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Type</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Period</th>
                <th class="px-6 py-4 text-right text-sm font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($experiences as $exp)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium">
                    {{ $exp->title }}
                    @if($exp->is_current)
                    <span class="ml-2 px-2 py-0.5 bg-green-100 text-green-600 text-xs rounded-full">Current</span>
                    @endif
                </td>
                <td class="px-6 py-4">{{ $exp->company }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 {{ $exp->type === 'work' ? 'bg-blue-100 text-blue-600' : 'bg-purple-100 text-purple-600' }} rounded-full text-sm capitalize">
                        {{ $exp->type }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $exp->duration }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.experiences.edit', $exp) }}" class="p-2 text-gray-400 hover:text-primary-500"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.experiences.destroy', $exp) }}" method="POST" class="inline" onsubmit="return confirm('Yakin?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-gray-400 hover:text-red-500"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada experience</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $experiences->links() }}</div>
@endsection

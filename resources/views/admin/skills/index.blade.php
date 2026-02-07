@extends('layouts.admin')

@section('title', 'Skills')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold">Skills</h1>
        <p class="text-gray-600">Kelola keahlian Anda</p>
    </div>
    <a href="{{ route('admin.skills.create') }}" class="btn-primary">
        <i class="fas fa-plus mr-2"></i>Tambah Skill
    </a>
</div>

<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-4 text-left text-sm font-semibold">Skill</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Category</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Proficiency</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                <th class="px-6 py-4 text-right text-sm font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($skills as $skill)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium">{{ $skill->name }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 bg-primary-100 text-primary-600 rounded-full text-sm">
                        {{ $skill->category }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-24 h-2 bg-gray-200 rounded-full">
                            <div class="h-full bg-primary-500 rounded-full" style="width: {{ $skill->proficiency }}%"></div>
                        </div>
                        <span class="text-sm text-gray-500">{{ $skill->proficiency }}%</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    @if($skill->is_active)
                    <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-sm">Active</span>
                    @else
                    <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-sm">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.skills.edit', $skill) }}" class="p-2 text-gray-400 hover:text-primary-500">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" class="inline" onsubmit="return confirm('Yakin?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-gray-400 hover:text-red-500">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                    Belum ada skill. <a href="{{ route('admin.skills.create') }}" class="text-primary-500 hover:underline">Tambah sekarang</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $skills->links() }}</div>
@endsection

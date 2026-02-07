@extends('layouts.admin')

@section('title', 'Projects')

@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-3xl font-bold">Projects</h1>
        <p class="text-gray-600">Kelola proyek portfolio Anda</p>
    </div>
    <a href="{{ route('admin.projects.create') }}" class="btn-primary">
        <i class="fas fa-plus mr-2"></i>Tambah Project
    </a>
</div>

<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-4 text-left text-sm font-semibold">Project</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Category</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Status</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Date</th>
                <th class="px-6 py-4 text-right text-sm font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($projects as $project)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-primary-400 to-accent-500 flex items-center justify-center text-white flex-shrink-0 overflow-hidden">
                            @if($project->image)
                            <img src="{{ Storage::url($project->image) }}" class="w-full h-full object-cover">
                            @else
                            <i class="fas fa-code"></i>
                            @endif
                        </div>
                        <div>
                            <h3 class="font-semibold">{{ $project->title }}</h3>
                            @if($project->is_featured)
                            <span class="text-xs text-yellow-500"><i class="fas fa-star"></i> Featured</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">
                        {{ $project->category ?? '-' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($project->is_active)
                    <span class="px-3 py-1 bg-green-100 text-green-600 rounded-full text-sm">Active</span>
                    @else
                    <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-sm">Draft</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">
                    {{ $project->project_date?->format('M Y') ?? '-' }}
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('portfolio.show', $project) }}" target="_blank" class="p-2 text-gray-400 hover:text-primary-500">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.projects.edit', $project) }}" class="p-2 text-gray-400 hover:text-primary-500">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                    <i class="fas fa-folder-open text-4xl mb-4 block text-gray-300"></i>
                    Belum ada project. <a href="{{ route('admin.projects.create') }}" class="text-primary-500 hover:underline">Tambah sekarang</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $projects->links() }}
</div>
@endsection

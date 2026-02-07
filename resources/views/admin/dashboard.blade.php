@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold">Dashboard</h1>
    <p class="text-gray-600">Selamat datang di panel admin portfolio</p>
</div>

{{-- Stats Grid --}}
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-primary-100 text-primary-500 flex items-center justify-center text-2xl">
                <i class="fas fa-folder"></i>
            </div>
            <div>
                <p class="text-3xl font-bold">{{ $stats['projects'] }}</p>
                <p class="text-gray-500">Projects</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl p-6 shadow-lg">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-accent-100 text-accent-500 flex items-center justify-center text-2xl">
                <i class="fas fa-code"></i>
            </div>
            <div>
                <p class="text-3xl font-bold">{{ $stats['skills'] }}</p>
                <p class="text-gray-500">Skills</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl p-6 shadow-lg">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-green-100 text-green-500 flex items-center justify-center text-2xl">
                <i class="fas fa-briefcase"></i>
            </div>
            <div>
                <p class="text-3xl font-bold">{{ $stats['experiences'] }}</p>
                <p class="text-gray-500">Experiences</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl p-6 shadow-lg">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-red-100 text-red-500 flex items-center justify-center text-2xl">
                <i class="fas fa-envelope"></i>
            </div>
            <div>
                <p class="text-3xl font-bold">{{ $stats['unread_messages'] }}</p>
                <p class="text-gray-500">Unread Messages</p>
            </div>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-8">
    {{-- Recent Projects --}}
    <div class="bg-white rounded-2xl p-6 shadow-lg">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold">Recent Projects</h2>
            <a href="{{ route('admin.projects.create') }}" class="text-primary-500 hover:text-primary-600">
                <i class="fas fa-plus"></i> Add New
            </a>
        </div>
        
        @if($recentProjects->count() > 0)
        <div class="space-y-4">
            @foreach($recentProjects as $project)
            <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-primary-400 to-accent-500 flex items-center justify-center text-white flex-shrink-0">
                    @if($project->image)
                    <img src="{{ Storage::url($project->image) }}" class="w-full h-full object-cover rounded-lg">
                    @else
                    <i class="fas fa-code"></i>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="font-medium truncate">{{ $project->title }}</h3>
                    <p class="text-sm text-gray-500">{{ $project->category ?? 'No Category' }}</p>
                </div>
                <a href="{{ route('admin.projects.edit', $project) }}" class="text-gray-400 hover:text-primary-500">
                    <i class="fas fa-edit"></i>
                </a>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 text-center py-8">Belum ada project</p>
        @endif
    </div>
    
    {{-- Recent Messages --}}
    <div class="bg-white rounded-2xl p-6 shadow-lg">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold">Recent Messages</h2>
            <a href="{{ route('admin.contacts.index') }}" class="text-primary-500 hover:text-primary-600">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        @if($recentMessages->count() > 0)
        <div class="space-y-4">
            @foreach($recentMessages as $message)
            <a href="{{ route('admin.contacts.show', $message) }}" class="block p-3 rounded-xl hover:bg-gray-50 transition-colors {{ !$message->is_read ? 'bg-primary-50' : '' }}">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center font-bold text-sm">
                        {{ substr($message->name, 0, 1) }}
                    </div>
                    <span class="font-medium">{{ $message->name }}</span>
                    @if(!$message->is_read)
                    <span class="w-2 h-2 bg-primary-500 rounded-full"></span>
                    @endif
                    <span class="text-sm text-gray-500 ml-auto">{{ $message->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-sm text-gray-600 truncate">{{ $message->subject ?? $message->message }}</p>
            </a>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 text-center py-8">Belum ada pesan</p>
        @endif
    </div>
</div>
@endsection

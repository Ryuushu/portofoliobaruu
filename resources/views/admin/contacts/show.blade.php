@extends('layouts.admin')
@section('title', 'View Message')
@section('content')
<div class="mb-8">
    <a href="{{ route('admin.contacts.index') }}" class="text-gray-600 hover:text-primary-500 mb-2 inline-block"><i class="fas fa-arrow-left mr-2"></i>Kembali</a>
    <h1 class="text-3xl font-bold">Message Detail</h1>
</div>

<div class="max-w-3xl">
    <div class="bg-white rounded-2xl p-6 shadow-lg">
        <div class="flex items-start justify-between mb-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-primary-400 to-accent-500 flex items-center justify-center text-white text-xl font-bold">
                    {{ substr($contact->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-xl font-bold">{{ $contact->name }}</h2>
                    <a href="mailto:{{ $contact->email }}" class="text-primary-500 hover:underline">{{ $contact->email }}</a>
                </div>
            </div>
            <span class="text-sm text-gray-500">{{ $contact->created_at->format('d M Y, H:i') }}</span>
        </div>
        
        @if($contact->subject)
        <div class="mb-4">
            <span class="text-sm text-gray-500">Subject:</span>
            <h3 class="text-lg font-semibold">{{ $contact->subject }}</h3>
        </div>
        @endif
        
        <div class="border-t border-gray-200 pt-6">
            <p class="whitespace-pre-wrap text-gray-700">{{ $contact->message }}</p>
        </div>
        
        <div class="mt-8 flex gap-4">
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}" class="btn-primary">
                <i class="fas fa-reply mr-2"></i>Reply via Email
            </a>
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-secondary text-red-500 border-red-500 hover:bg-red-500 hover:text-white">
                    <i class="fas fa-trash mr-2"></i>Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

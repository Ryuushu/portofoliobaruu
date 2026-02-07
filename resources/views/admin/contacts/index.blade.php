@extends('layouts.admin')
@section('title', 'Messages')
@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold">Messages</h1>
    <p class="text-gray-600">Pesan dari form kontak</p>
</div>

<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-4 text-left text-sm font-semibold">From</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Subject</th>
                <th class="px-6 py-4 text-left text-sm font-semibold">Date</th>
                <th class="px-6 py-4 text-right text-sm font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($contacts as $contact)
            <tr class="hover:bg-gray-50 {{ !$contact->is_read ? 'bg-primary-50' : '' }}">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        @if(!$contact->is_read)
                        <span class="w-2 h-2 bg-primary-500 rounded-full"></span>
                        @endif
                        <div>
                            <p class="font-medium">{{ $contact->name }}</p>
                            <p class="text-sm text-gray-500">{{ $contact->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-600">
                    {{ $contact->subject ?? Str::limit($contact->message, 50) }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">
                    {{ $contact->created_at->diffForHumans() }}
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.contacts.show', $contact) }}" class="p-2 text-gray-400 hover:text-primary-500"><i class="fas fa-eye"></i></a>
                        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="inline" onsubmit="return confirm('Yakin?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-gray-400 hover:text-red-500"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-6 py-12 text-center text-gray-500">Belum ada pesan</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $contacts->links() }}</div>
@endsection

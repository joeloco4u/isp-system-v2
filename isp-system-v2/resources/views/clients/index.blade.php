@extends('layouts.app')

@section('title', 'Clients')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-light tracking-wide text-white">All Clients</h2>
    <a href="{{ route('clients.create') }}" class="border border-white text-white px-6 py-3 text-xs tracking-widest uppercase hover:bg-white hover:text-black transition-colors rounded-none">New Client</a>
</div>

<div class="border border-zinc-800 bg-zinc-950 overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="bg-zinc-900/30">
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">DNI</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Name</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Phone</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Email</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Status</th>
                <th class="text-right px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-800">
            @forelse ($clients as $client)
            <tr class="hover:bg-zinc-900/20 transition-colors">
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $client->dni }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $client->names }} {{ $client->lastnames }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $client->phone }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $client->email }}</td>
                <td class="px-6 py-4">
                    @if ($client->status === 'active')
                        <span class="text-[10px] uppercase tracking-widest px-3 py-1 border border-green-800 text-green-400">Active</span>
                    @else
                        <span class="text-[10px] uppercase tracking-widest px-3 py-1 border border-red-800 text-red-400">Inactive</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('clients.show', $client) }}" class="text-[10px] uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">View</a>
                        <a href="{{ route('clients.edit', $client) }}" class="text-[10px] uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">Edit</a>
                        <form action="{{ route('clients.destroy', $client) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this client?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-[10px] uppercase tracking-widest text-red-500 hover:text-red-400 transition-colors">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-zinc-500 text-sm">No clients found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $clients->links() }}
</div>
@endsection

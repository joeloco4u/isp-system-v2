@extends('layouts.app')

@section('title', 'Devices')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-light tracking-wide text-white">All Devices</h2>
    <a href="{{ route('devices.create') }}" class="border border-white text-white px-6 py-3 text-xs tracking-widest uppercase hover:bg-white hover:text-black transition-colors rounded-none">New Device</a>
</div>

<div class="border border-zinc-800 bg-zinc-950 overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="bg-zinc-900/30">
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">MAC Code</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Brand</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Model</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Client</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Status</th>
                <th class="text-right px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-800">
            @forelse ($devices as $device)
            <tr class="hover:bg-zinc-900/20 transition-colors">
                <td class="px-6 py-4 text-sm text-zinc-200 font-mono">{{ $device->mac_code }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $device->brand }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $device->model }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $device->client->names ?? '—' }}</td>
                <td class="px-6 py-4">
                    @if ($device->status === 'assigned')
                        <span class="text-[10px] uppercase tracking-widest px-3 py-1 border border-blue-800 text-blue-400">Assigned</span>
                    @else
                        <span class="text-[10px] uppercase tracking-widest px-3 py-1 border border-green-800 text-green-400">Available</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('devices.show', $device) }}" class="text-[10px] uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">View</a>
                        <a href="{{ route('devices.edit', $device) }}" class="text-[10px] uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">Edit</a>
                        <form action="{{ route('devices.destroy', $device) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this device?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-[10px] uppercase tracking-widest text-red-500 hover:text-red-400 transition-colors">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-zinc-500 text-sm">No devices found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $devices->links() }}
</div>
@endsection

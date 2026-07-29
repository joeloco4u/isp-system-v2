@extends('layouts.app')

@section('title', 'Tickets')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-light tracking-wide text-white">All Tickets</h2>
    <a href="{{ route('tickets.create') }}" class="border border-white text-white px-6 py-3 text-xs tracking-widest uppercase hover:bg-white hover:text-black transition-colors rounded-none">New Ticket</a>
</div>

<div class="border border-zinc-800 bg-zinc-950 overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="bg-zinc-900/30">
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Ticket #</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Client</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Description</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Assigned To</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Date</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Status</th>
                <th class="text-right px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-800">
            @forelse ($tickets as $ticket)
            <tr class="hover:bg-zinc-900/20 transition-colors">
                <td class="px-6 py-4 text-sm text-zinc-200 font-mono">{{ $ticket->ticket_number }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $ticket->client->names ?? '—' }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200 max-w-xs truncate">{{ $ticket->description }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $ticket->employee->full_name ?? '—' }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $ticket->report_date->format('d M Y') }}</td>
                <td class="px-6 py-4">
                    @if ($ticket->status === 'open')
                        <span class="text-[10px] uppercase tracking-widest px-3 py-1 border border-blue-800 text-blue-400">Open</span>
                    @elseif ($ticket->status === 'in_progress')
                        <span class="text-[10px] uppercase tracking-widest px-3 py-1 border border-yellow-800 text-yellow-400">In Progress</span>
                    @else
                        <span class="text-[10px] uppercase tracking-widest px-3 py-1 border border-green-800 text-green-400">Resolved</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('tickets.show', $ticket) }}" class="text-[10px] uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">View</a>
                        <a href="{{ route('tickets.edit', $ticket) }}" class="text-[10px] uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">Edit</a>
                        <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this ticket?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-[10px] uppercase tracking-widest text-red-500 hover:text-red-400 transition-colors">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-12 text-center text-zinc-500 text-sm">No tickets found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $tickets->links() }}
</div>
@endsection

@extends('layouts.app')

@section('title', 'Edit Ticket')

@section('content')
<div class="border border-zinc-800 bg-zinc-950 p-8">
    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="ticket_number" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Ticket Number</label>
                <input type="text" name="ticket_number" id="ticket_number" value="{{ old('ticket_number', $ticket->ticket_number) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="TKT-001">
                @error('ticket_number')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="report_date" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Report Date</label>
                <input type="date" name="report_date" id="report_date" value="{{ old('report_date', $ticket->report_date->format('Y-m-d')) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors">
                @error('report_date')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="client_id" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Client</label>
                <select name="client_id" id="client_id" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors">
                    <option value="">— Select Client —</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id', $ticket->client_id) == $client->id ? 'selected' : '' }}>{{ $client->names }} {{ $client->lastnames }} ({{ $client->dni }})</option>
                    @endforeach
                </select>
                @error('client_id')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="employee_id" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Assigned To</label>
                <select name="employee_id" id="employee_id" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors">
                    <option value="">— Unassigned —</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" {{ old('employee_id', $ticket->employee_id) == $employee->id ? 'selected' : '' }}>{{ $employee->full_name }}</option>
                    @endforeach
                </select>
                @error('employee_id')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="status" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Status</label>
                <select name="status" id="status" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors">
                    <option value="open" {{ old('status', $ticket->status) === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ old('status', $ticket->status) === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ old('status', $ticket->status) === 'resolved' ? 'selected' : '' }}>Resolved</option>
                </select>
                @error('status')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div class="md:col-span-2">
                <label for="description" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="Describe the issue...">{{ old('description', $ticket->description) }}</textarea>
                @error('description')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-zinc-800">
            <a href="{{ route('tickets.index') }}" class="border border-zinc-800 text-zinc-400 px-6 py-3 text-xs tracking-widest uppercase hover:bg-zinc-800/30 transition-colors rounded-none">Cancel</a>
            <button type="submit" class="border border-white text-white px-6 py-3 text-xs tracking-widest uppercase hover:bg-white hover:text-black transition-colors rounded-none">Update</button>
        </div>
    </form>
</div>
@endsection

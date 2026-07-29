@extends('layouts.app')

@section('title', 'Edit Device')

@section('content')
<div class="border border-zinc-800 bg-zinc-950 p-8">
    <form action="{{ route('devices.update', $device) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="mac_code" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">MAC Code</label>
                <input type="text" name="mac_code" id="mac_code" value="{{ old('mac_code', $device->mac_code) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="AA:BB:CC:DD:EE:FF">
                @error('mac_code')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="brand" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Brand</label>
                <input type="text" name="brand" id="brand" value="{{ old('brand', $device->brand) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="TP-Link">
                @error('brand')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="model" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Model</label>
                <input type="text" name="model" id="model" value="{{ old('model', $device->model) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="Archer C7">
                @error('model')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="status" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Status</label>
                <select name="status" id="status" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors">
                    <option value="available" {{ old('status', $device->status) === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="assigned" {{ old('status', $device->status) === 'assigned' ? 'selected' : '' }}>Assigned</option>
                </select>
                @error('status')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div class="md:col-span-2">
                <label for="client_id" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Assign to Client</label>
                <select name="client_id" id="client_id" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors">
                    <option value="">— Unassigned —</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id', $device->client_id) == $client->id ? 'selected' : '' }}>{{ $client->names }} {{ $client->lastnames }} ({{ $client->dni }})</option>
                    @endforeach
                </select>
                @error('client_id')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-zinc-800">
            <a href="{{ route('devices.index') }}" class="border border-zinc-800 text-zinc-400 px-6 py-3 text-xs tracking-widest uppercase hover:bg-zinc-800/30 transition-colors rounded-none">Cancel</a>
            <button type="submit" class="border border-white text-white px-6 py-3 text-xs tracking-widest uppercase hover:bg-white hover:text-black transition-colors rounded-none">Update</button>
        </div>
    </form>
</div>
@endsection

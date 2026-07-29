@extends('layouts.app')

@section('title', 'Edit Client')

@section('content')
<div class="border border-zinc-800 bg-zinc-950 p-8">
    <form action="{{ route('clients.update', $client) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="dni" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">DNI</label>
                <input type="text" name="dni" id="dni" value="{{ old('dni', $client->dni) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="12345678">
                @error('dni')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="email" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $client->email) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="client@example.com">
                @error('email')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="names" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">First Name</label>
                <input type="text" name="names" id="names" value="{{ old('names', $client->names) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="John">
                @error('names')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="lastnames" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Last Name</label>
                <input type="text" name="lastnames" id="lastnames" value="{{ old('lastnames', $client->lastnames) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="Doe">
                @error('lastnames')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div class="md:col-span-2">
                <label for="address" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Address</label>
                <input type="text" name="address" id="address" value="{{ old('address', $client->address) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="123 Main St">
                @error('address')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="phone" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Phone</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $client->phone) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="+1 555 123 4567">
                @error('phone')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="status" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Status</label>
                <select name="status" id="status" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors">
                    <option value="active" {{ old('status', $client->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $client->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-zinc-800">
            <a href="{{ route('clients.index') }}" class="border border-zinc-800 text-zinc-400 px-6 py-3 text-xs tracking-widest uppercase hover:bg-zinc-800/30 transition-colors rounded-none">Cancel</a>
            <button type="submit" class="border border-white text-white px-6 py-3 text-xs tracking-widest uppercase hover:bg-white hover:text-black transition-colors rounded-none">Update</button>
        </div>
    </form>
</div>
@endsection

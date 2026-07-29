@extends('layouts.app')

@section('title', 'Edit Plan')

@section('content')
<div class="border border-zinc-800 bg-zinc-950 p-8">
    <form action="{{ route('plans.update', $plan) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="name" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $plan->name) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="Fibre 100">
                @error('name')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="speed" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Speed (Mbps)</label>
                <input type="number" name="speed" id="speed" value="{{ old('speed', $plan->speed) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="100">
                @error('speed')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="monthly_price" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Monthly Price ($)</label>
                <input type="number" name="monthly_price" id="monthly_price" step="0.01" value="{{ old('monthly_price', $plan->monthly_price) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="49.99">
                @error('monthly_price')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div class="md:col-span-2">
                <label for="description" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="Optional description...">{{ old('description', $plan->description) }}</textarea>
                @error('description')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-zinc-800">
            <a href="{{ route('plans.index') }}" class="border border-zinc-800 text-zinc-400 px-6 py-3 text-xs tracking-widest uppercase hover:bg-zinc-800/30 transition-colors rounded-none">Cancel</a>
            <button type="submit" class="border border-white text-white px-6 py-3 text-xs tracking-widest uppercase hover:bg-white hover:text-black transition-colors rounded-none">Update</button>
        </div>
    </form>
</div>
@endsection

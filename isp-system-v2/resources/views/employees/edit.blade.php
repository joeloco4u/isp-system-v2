@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
<div class="border border-zinc-800 bg-zinc-950 p-8">
    <form action="{{ route('employees.update', $employee) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="identification" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Identification</label>
                <input type="text" name="identification" id="identification" value="{{ old('identification', $employee->identification) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="EMP-001">
                @error('identification')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="full_name" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Full Name</label>
                <input type="text" name="full_name" id="full_name" value="{{ old('full_name', $employee->full_name) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="John Doe">
                @error('full_name')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="position" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Position</label>
                <input type="text" name="position" id="position" value="{{ old('position', $employee->position) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="Field Technician">
                @error('position')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="phone" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Phone</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone', $employee->phone) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="+1 555 123 4567">
                @error('phone')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div class="md:col-span-2">
                <label for="coverage_zone" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Coverage Zone</label>
                <input type="text" name="coverage_zone" id="coverage_zone" value="{{ old('coverage_zone', $employee->coverage_zone) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="North District">
                @error('coverage_zone')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-zinc-800">
            <a href="{{ route('employees.index') }}" class="border border-zinc-800 text-zinc-400 px-6 py-3 text-xs tracking-widest uppercase hover:bg-zinc-800/30 transition-colors rounded-none">Cancel</a>
            <button type="submit" class="border border-white text-white px-6 py-3 text-xs tracking-widest uppercase hover:bg-white hover:text-black transition-colors rounded-none">Update</button>
        </div>
    </form>
</div>
@endsection

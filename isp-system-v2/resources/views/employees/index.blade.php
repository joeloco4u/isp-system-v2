@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-light tracking-wide text-white">All Employees</h2>
    <a href="{{ route('employees.create') }}" class="border border-white text-white px-6 py-3 text-xs tracking-widest uppercase hover:bg-white hover:text-black transition-colors rounded-none">New Employee</a>
</div>

<div class="border border-zinc-800 bg-zinc-950 overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="bg-zinc-900/30">
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Identification</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Full Name</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Position</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Phone</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Coverage Zone</th>
                <th class="text-right px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-800">
            @forelse ($employees as $employee)
            <tr class="hover:bg-zinc-900/20 transition-colors">
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $employee->identification }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $employee->full_name }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $employee->position }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $employee->phone }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $employee->coverage_zone }}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('employees.show', $employee) }}" class="text-[10px] uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">View</a>
                        <a href="{{ route('employees.edit', $employee) }}" class="text-[10px] uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">Edit</a>
                        <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this employee?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-[10px] uppercase tracking-widest text-red-500 hover:text-red-400 transition-colors">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-zinc-500 text-sm">No employees found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $employees->links() }}
</div>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="border border-zinc-800 bg-zinc-950 p-6 rounded-none">
            <p class="text-[10px] tracking-widest uppercase text-zinc-500 mb-1">Total Clients</p>
            <p class="text-3xl font-light text-white">{{ App\Models\Client::count() }}</p>
        </div>
        <div class="border border-zinc-800 bg-zinc-950 p-6 rounded-none">
            <p class="text-[10px] tracking-widest uppercase text-zinc-500 mb-1">Open Tickets</p>
            <p class="text-3xl font-light text-white">{{ App\Models\Ticket::where('status', 'open')->count() }}</p>
        </div>
        <div class="border border-zinc-800 bg-zinc-950 p-6 rounded-none">
            <p class="text-[10px] tracking-widest uppercase text-zinc-500 mb-1">Pending Invoices</p>
            <p class="text-3xl font-light text-white">{{ App\Models\Invoice::where('status', 'pending')->count() }}</p>
        </div>
    </div>

    <div class="mt-10 border border-zinc-800 bg-zinc-950 p-8 rounded-none text-center">
        <p class="text-zinc-500 text-sm tracking-wide">Select a module from the sidebar to begin.</p>
    </div>
@endsection

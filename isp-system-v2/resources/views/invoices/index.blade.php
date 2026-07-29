@extends('layouts.app')

@section('title', 'Invoices')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h2 class="text-lg font-light tracking-wide text-white">All Invoices</h2>
    <a href="{{ route('invoices.create') }}" class="border border-white text-white px-6 py-3 text-xs tracking-widest uppercase hover:bg-white hover:text-black transition-colors rounded-none">New Invoice</a>
</div>

<div class="border border-zinc-800 bg-zinc-950 overflow-hidden">
    <table class="w-full">
        <thead>
            <tr class="bg-zinc-900/30">
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Invoice #</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Client</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Plan</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Amount</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Issue Date</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Due Date</th>
                <th class="text-left px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Status</th>
                <th class="text-right px-6 py-4 text-[10px] uppercase tracking-widest text-zinc-500 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-800">
            @forelse ($invoices as $invoice)
            <tr class="hover:bg-zinc-900/20 transition-colors">
                <td class="px-6 py-4 text-sm text-zinc-200 font-mono">{{ $invoice->invoice_number }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $invoice->client->names ?? '—' }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $invoice->plan->name ?? '—' }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">${{ number_format($invoice->amount, 2) }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $invoice->issue_date->format('d M Y') }}</td>
                <td class="px-6 py-4 text-sm text-zinc-200">{{ $invoice->due_date->format('d M Y') }}</td>
                <td class="px-6 py-4">
                    @if ($invoice->status === 'paid')
                        <span class="text-[10px] uppercase tracking-widest px-3 py-1 border border-green-800 text-green-400">Paid</span>
                    @else
                        <span class="text-[10px] uppercase tracking-widest px-3 py-1 border border-yellow-800 text-yellow-400">Pending</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('invoices.show', $invoice) }}" class="text-[10px] uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">View</a>
                        <a href="{{ route('invoices.edit', $invoice) }}" class="text-[10px] uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">Edit</a>
                        <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this invoice?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-[10px] uppercase tracking-widest text-red-500 hover:text-red-400 transition-colors">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-12 text-center text-zinc-500 text-sm">No invoices found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $invoices->links() }}
</div>
@endsection

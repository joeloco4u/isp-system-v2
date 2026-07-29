@extends('layouts.app')

@section('title', 'Edit Invoice')

@section('content')
<div class="border border-zinc-800 bg-zinc-950 p-8">
    <form action="{{ route('invoices.update', $invoice) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="invoice_number" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Invoice Number</label>
                <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number', $invoice->invoice_number) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="INV-001">
                @error('invoice_number')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="amount" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Amount ($)</label>
                <input type="number" name="amount" id="amount" step="0.01" value="{{ old('amount', $invoice->amount) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors" placeholder="49.99">
                @error('amount')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="client_id" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Client</label>
                <select name="client_id" id="client_id" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors">
                    <option value="">— Select Client —</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id', $invoice->client_id) == $client->id ? 'selected' : '' }}>{{ $client->names }} {{ $client->lastnames }} ({{ $client->dni }})</option>
                    @endforeach
                </select>
                @error('client_id')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="plan_id" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Plan</label>
                <select name="plan_id" id="plan_id" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors">
                    <option value="">— Select Plan —</option>
                    @foreach ($plans as $plan)
                        <option value="{{ $plan->id }}" {{ old('plan_id', $invoice->plan_id) == $plan->id ? 'selected' : '' }}>{{ $plan->name }} (${{ number_format($plan->monthly_price, 2) }})</option>
                    @endforeach
                </select>
                @error('plan_id')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="issue_date" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Issue Date</label>
                <input type="date" name="issue_date" id="issue_date" value="{{ old('issue_date', $invoice->issue_date->format('Y-m-d')) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors">
                @error('issue_date')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="due_date" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Due Date</label>
                <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors">
                @error('due_date')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="status" class="text-[10px] uppercase tracking-widest text-zinc-500 mb-2 block">Status</label>
                <select name="status" id="status" class="w-full bg-transparent border border-zinc-800 text-white px-4 py-3 rounded-none focus:outline-none focus:border-white transition-colors">
                    <option value="pending" {{ old('status', $invoice->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ old('status', $invoice->status) === 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
                @error('status')
                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-zinc-800">
            <a href="{{ route('invoices.index') }}" class="border border-zinc-800 text-zinc-400 px-6 py-3 text-xs tracking-widest uppercase hover:bg-zinc-800/30 transition-colors rounded-none">Cancel</a>
            <button type="submit" class="border border-white text-white px-6 py-3 text-xs tracking-widest uppercase hover:bg-white hover:text-black transition-colors rounded-none">Update</button>
        </div>
    </form>
</div>
@endsection

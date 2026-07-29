@extends('layouts.app')

@section('title', 'Planes de Servicio')

@section('content')
<div class="flex justify-between items-end mb-8 border-b border-zinc-800 pb-4">
    <div>
        <h2 class="text-2xl font-light text-white tracking-wide uppercase">Planes</h2>
        <p class="text-zinc-500 text-sm mt-1">Catálogo de velocidades y precios.</p>
    </div>
    <a href="{{ route('plans.create') }}" class="border border-white text-white px-6 py-2 text-xs tracking-widest uppercase hover:bg-white hover:text-black transition-colors rounded-none">
        + Nuevo Plan
    </a>
</div>

<div class="border border-zinc-800 bg-zinc-950">
    <table class="w-full text-left text-sm text-zinc-400">
        <thead class="text-[10px] uppercase tracking-widest text-zinc-500 border-b border-zinc-800 bg-zinc-900/30">
            <tr>
                <th class="px-6 py-4 font-normal">Plan</th>
                <th class="px-6 py-4 font-normal">Velocidad</th>
                <th class="px-6 py-4 font-normal">Precio Mensual</th>
                <th class="px-6 py-4 font-normal text-right">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-zinc-800">
            @forelse ($plans as $plan)
            <tr class="hover:bg-zinc-900/50 transition-colors">
                <td class="px-6 py-4 text-zinc-200">{{ $plan->name }}</td>
                <td class="px-6 py-4">{{ $plan->speed }} Mbps</td>
                <td class="px-6 py-4">${{ number_format($plan->monthly_price, 2) }}</td>
                <td class="px-6 py-4 text-right space-x-4">
                    <a href="{{ route('plans.edit', $plan) }}" class="text-[10px] uppercase tracking-widest text-zinc-500 hover:text-white transition-colors">Editar</a>
                    <form action="{{ route('plans.destroy', $plan) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[10px] uppercase tracking-widest text-red-900 hover:text-red-500 transition-colors" onclick="return confirm('¿Eliminar este plan?')">Borrar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-16 text-center text-zinc-600 text-xs tracking-widest uppercase">
                    No hay planes registrados
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $plans->links() }}
</div>
@endsection
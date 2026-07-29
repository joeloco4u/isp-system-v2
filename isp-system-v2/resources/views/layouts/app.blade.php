<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-black">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ISP System') — Management</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-black text-zinc-200 font-sans antialiased min-h-screen flex">

    {{-- SIDEBAR --}}
    <aside class="w-64 h-screen fixed left-0 top-0 bg-zinc-950 border-r border-zinc-800 flex flex-col z-50">
        {{-- Brand --}}
        <div class="h-16 flex items-center px-6 border-b border-zinc-800">
            <span class="text-sm font-bold tracking-[0.2em] uppercase text-white">ISP System</span>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-6 space-y-1 overflow-y-auto">
            <x-nav-link href="{{ route('clients.index') }}" :active="request()->routeIs('clients.*')">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
                Clients
            </x-nav-link>

            <x-nav-link href="{{ route('plans.index') }}" :active="request()->routeIs('plans.*')">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                Plans
            </x-nav-link>

            <x-nav-link href="{{ route('devices.index') }}" :active="request()->routeIs('devices.*')">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                Devices
            </x-nav-link>

            <x-nav-link href="{{ route('employees.index') }}" :active="request()->routeIs('employees.*')">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Employees
            </x-nav-link>

            <x-nav-link href="{{ route('tickets.index') }}" :active="request()->routeIs('tickets.*')">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                Tickets
            </x-nav-link>

            <x-nav-link href="{{ route('invoices.index') }}" :active="request()->routeIs('invoices.*')">
                <svg class="w-4 h-4 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Invoices
            </x-nav-link>
        </nav>

        {{-- Footer --}}
        <div class="px-6 py-4 border-t border-zinc-800">
            <p class="text-[10px] tracking-widest uppercase text-zinc-600">v1.0.0</p>
        </div>
    </aside>

    {{-- MAIN --}}
    <main class="ml-64 flex-1 min-h-screen">
        {{-- Top bar --}}
        <header class="h-16 border-b border-zinc-800 flex items-center justify-between px-8 bg-zinc-950/50 backdrop-blur-sm sticky top-0 z-40">
            <h1 class="text-sm font-semibold tracking-wide text-zinc-100">@yield('title', 'Dashboard')</h1>
            <div class="flex items-center gap-4 text-zinc-500 text-xs">
                <span>{{ now()->format('d M Y') }}</span>
                <span class="w-px h-4 bg-zinc-800"></span>
                <span class="text-zinc-400">ISP System</span>
            </div>
        </header>

        {{-- Page Content --}}
        <section class="p-8">
            {{-- Session flashes --}}
            @if (session('success'))
                <div class="mb-6 border border-zinc-800 bg-zinc-950 px-5 py-3 text-sm text-zinc-300 rounded-none">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </section>
    </main>

</body>
</html>

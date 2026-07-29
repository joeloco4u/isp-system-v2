@props(['active' => false, 'href' => '#'])

@php
$classes = $active
    ? 'flex items-center px-3 py-2 text-sm font-medium text-white bg-zinc-800/50 border-l-2 border-white'
    : 'flex items-center px-3 py-2 text-sm font-medium text-zinc-400 hover:text-zinc-200 hover:bg-zinc-800/30 border-l-2 border-transparent';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

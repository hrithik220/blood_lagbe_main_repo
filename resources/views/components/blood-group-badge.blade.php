@props([
    'group',
    'size' => 'md',
])

@php
    $classes = match ($size) {
        'sm' => 'px-2 py-0.5 text-[11px] rounded-md',
        'lg' => 'px-4 py-1.5 text-lg rounded-xl',
        default => 'px-2.5 py-1 text-sm rounded-lg',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center justify-center bg-brand-600 font-bold tracking-wide text-white shadow-sm '.$classes]) }}>
    {{ $group }}
</span>

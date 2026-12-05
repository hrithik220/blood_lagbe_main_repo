@props([
    'href' => null,
    'class' => 'h-10 w-10',
])

@if ($href)
    <a href="{{ $href }}" class="flex items-center gap-2.5 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">
        <x-brand-logo class="{{ $class }}" />
        <span class="font-display text-xl font-extrabold tracking-tight text-gray-900">
            Blood<span class="text-brand-600">Lagbe</span>
        </span>
    </a>
@else
    <span class="flex items-center gap-2.5">
        <x-brand-logo class="{{ $class }}" />
        <span class="font-display text-xl font-extrabold tracking-tight text-gray-900">
            Blood<span class="text-brand-600">Lagbe</span>
        </span>
    </span>
@endif

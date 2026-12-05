@props([
    'donor',
    'eligibility',
    'size' => 'md',
])

@php
    $eligible = $eligibility->isEligible($donor);
    $countdown = $eligibility->countdown($donor);
    $compact = $size === 'sm';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full font-semibold '.($compact ? 'px-2 py-0.5 text-[11px]' : 'px-2.5 py-1 text-xs').($eligible ? ' bg-emerald-100 text-emerald-700' : ' bg-amber-100 text-amber-800')]) }}
      title="{{ $eligible ? 'This donor has waited long enough to donate again.' : 'This donor last donated recently. The recommended gap is '.config('bloodlagbe.donation_gap_days').' days.' }}">
    <span class="relative flex h-1.5 w-1.5">
        @if ($eligible)
            <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-emerald-500"></span>
            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
        @else
            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-amber-600"></span>
        @endif
    </span>

    {{ $eligible ? 'Eligible to Donate' : $countdown }}
</span>

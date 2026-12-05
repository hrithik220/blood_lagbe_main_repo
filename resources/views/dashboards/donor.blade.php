<x-layouts.public title="Donor dashboard">
    @php
        $eligible = $eligibility->isEligible($donor);
        $nextEligible = $eligibility->nextEligibleDate($donor);
    @endphp

    {{-- Header --}}
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="section-eyebrow">Donor dashboard</span>
                    <h1 class="font-display text-3xl font-extrabold tracking-tight text-gray-900">
                        Welcome back, {{ explode(' ', $donor->name)[0] }}
                    </h1>
                    <p class="mt-2 text-sm text-gray-600">
                        Your eligibility, matching requests and donation history, all in one place.
                    </p>
                </div>

                <form method="POST" action="{{ route('donor.availability') }}">
                    @csrf
                    <button type="submit"
                            class="btn {{ $donor->is_available ? 'btn-secondary' : 'btn-primary' }}">
                        <span class="relative flex h-2 w-2">
                            @if ($donor->is_available)
                                <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-emerald-500"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-600"></span>
                            @else
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-gray-400"></span>
                            @endif
                        </span>
                        {{ $donor->is_available ? 'Mark as unavailable' : 'Mark as available' }}
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="container-page py-10">
        {{-- Eligibility banner --}}
        <div class="card card-body {{ $eligible ? 'border-emerald-200 bg-emerald-50/50' : 'border-amber-200 bg-amber-50/50' }}">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $eligible ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                        <x-icon name="heart-pulse" class="h-6 w-6" />
                    </span>
                    <div>
                        <h2 class="font-display text-lg font-bold text-gray-900">
                            {{ $eligible ? 'You are eligible to donate' : 'You are not eligible yet' }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-700">
                            @if ($eligible)
                                Your last donation was
                                @if ($donor->last_donation_date)
                                    {{ $donor->last_donation_date->format('d M Y') }},
                                @else
                                    never recorded,
                                @endif
                                which is more than the {{ $eligibility->gapDays() }} day gap. You can respond to matching requests.
                            @else
                                You donated {{ $donor->last_donation_date?->format('d M Y') ?? 'recently' }}.
                                You can respond to requests, but please note the {{ $eligibility->gapDays() }} day recommended gap
                                between donations.
                            @endif
                        </p>
                    </div>
                </div>

                <div class="text-right">
                    <x-eligibility-badge :donor="$donor" :eligibility="$eligibility" size="lg" />
                    @if ($nextEligible && ! $eligible)
                        <p class="mt-2 text-xs text-gray-600">
                            Next eligible on {{ $nextEligible->format('d M Y') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Stats --}}
        <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([
                ['droplet', 'Your blood group', $donor->blood_group ?? '—'],
                ['award', 'Donations made', $totalDonations],
                ['heart-handshake', 'Offers made', $donor->requestResponses()->count()],
                ['map-pin', 'Your area', $donor->district?->name ?? 'Not set'],
            ] as [$icon, $label, $value])
                <div class="card card-body">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                        <x-icon :name="$icon" class="h-5 w-5" />
                    </span>
                    <p class="mt-3 font-display text-xl font-extrabold text-gray-900">{{ $value }}</p>
                    <p class="mt-0.5 text-xs text-gray-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            {{-- Matching requests --}}
            <div class="lg:col-span-2">
                <div class="card card-body">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="flex items-center gap-2 text-base font-bold text-gray-900">
                            <x-icon name="heart-pulse" class="h-4 w-4 text-brand-600" />
                            Matching requests
                        </h2>
                        <a href="{{ route('donor.requests') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">
                            See all &rarr;
                        </a>
                    </div>

                    <p class="mt-1.5 text-sm text-gray-600">
                        Open requests for {{ $donor->blood_group ?? 'your blood group' }} in your area.
                    </p>

                    @if ($matchingRequests->isEmpty())
                        <div class="mt-5 rounded-xl border border-dashed border-gray-200 py-12 text-center">
                            <x-icon name="check-circle" class="mx-auto h-9 w-9 text-emerald-500" />
                            <p class="mt-3 text-sm font-medium text-gray-700">No matching requests right now</p>
                            <p class="mt-1 text-xs text-gray-500">We will notify you as soon as one appears.</p>
                        </div>
                    @else
                        <div class="mt-5 space-y-3">
                            @foreach ($matchingRequests as $request)
                                <a href="{{ route('requests.show', $request) }}"
                                   class="block rounded-xl border border-gray-200 p-4 transition hover:border-brand-300 hover:bg-brand-50/30">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div class="flex min-w-0 items-start gap-3">
                                            <x-blood-group-badge :group="$request->blood_group" />
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-bold text-gray-900">{{ $request->patient_name }}</p>
                                                <p class="mt-0.5 flex items-center gap-1.5 truncate text-xs text-gray-500">
                                                    <x-icon name="hospital" class="h-3.5 w-3.5 shrink-0" />
                                                    {{ $request->hospital }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex shrink-0 items-center gap-2">
                                            @if ($request->urgency === 'Critical')
                                                <span class="badge bg-brand-600 text-white">Critical</span>
                                            @elseif ($request->urgency === 'Urgent')
                                                <span class="badge-warning">Urgent</span>
                                            @endif
                                            <span class="text-xs text-gray-500">
                                                {{ $request->needed_by->format('d M') }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        @if ($matchingRequests->hasPages())
                            <div class="mt-5">{{ $matchingRequests->links() }}</div>
                        @endif
                    @endif
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-4">
                <div class="card card-body">
                    <h2 class="text-sm font-bold text-gray-900">Your recent offers</h2>

                    @if ($myResponses->isEmpty())
                        <p class="mt-3 text-sm text-gray-600">You have not offered to donate yet.</p>
                    @else
                        <ul class="mt-3 space-y-3">
                            @foreach ($myResponses as $response)
                                <li class="border-b border-gray-100 pb-3 last:border-0 last:pb-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="truncate text-sm font-medium text-gray-900">
                                            {{ $response->bloodRequest?->patient_name ?? 'A request' }}
                                        </p>
                                        <span class="shrink-0 rounded-md px-1.5 py-0.5 text-[10px] font-bold uppercase {{ match ($response->status) {
                                            'accepted' => 'bg-emerald-100 text-emerald-700',
                                            'declined', 'withdrawn' => 'bg-gray-100 text-gray-500',
                                            default => 'bg-brand-100 text-brand-700',
                                        } }}">
                                            {{ $response->status }}
                                        </span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-gray-500">{{ $response->bloodRequest?->hospital }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="card card-body">
                    <h2 class="text-sm font-bold text-gray-900">Donation history</h2>

                    @if ($history->isEmpty())
                        <p class="mt-3 text-sm text-gray-600">No donations recorded yet.</p>
                    @else
                        <ul class="mt-3 space-y-3">
                            @foreach ($history->take(5) as $donation)
                                <li class="flex items-start justify-between gap-3 border-b border-gray-100 pb-3 last:border-0 last:pb-0">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-gray-900">
                                            {{ $donation->bloodRequest?->patient_name ?? 'Donation' }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-gray-500">{{ $donation->hospital }}</p>
                                    </div>
                                    <span class="shrink-0 text-xs font-medium text-gray-500">
                                        {{ $donation->donated_at->format('d M Y') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('donor.history') }}" class="btn-secondary btn-sm mt-4 w-full">View full history</a>
                    @endif
                </div>

                <a href="{{ route('donor.profile.edit') }}" class="card card-body block transition hover:border-brand-300 hover:bg-brand-50/30">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gray-100 text-gray-600">
                            <x-icon name="user" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-sm font-bold text-gray-900">Edit your donor profile</p>
                            <p class="mt-0.5 text-xs text-gray-500">Blood group, location and phone</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>
</x-layouts.public>

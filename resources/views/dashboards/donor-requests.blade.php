<x-layouts.public title="Matching requests">
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="section-eyebrow">Donor area</span>
                    <h1 class="font-display text-3xl font-extrabold tracking-tight text-gray-900">
                        Matching requests
                    </h1>
                    <p class="mt-2 text-sm text-gray-600">
                        Open requests for {{ $donor->blood_group ?? 'your blood group' }} in
                        {{ $donor->district?->name ?? 'your area' }} and the wider division.
                    </p>
                </div>

                <a href="{{ route('donor.dashboard') }}" class="btn-secondary btn-sm">Back to dashboard</a>
            </div>
        </div>
    </section>

    <section class="container-page py-10">
        @if (! $eligibility->isEligible($donor))
            <div class="card card-body mb-6 border-amber-200 bg-amber-50/50">
                <div class="flex gap-3">
                    <x-icon name="info" class="h-5 w-5 shrink-0 text-amber-600" />
                    <div>
                        <p class="text-sm font-semibold text-gray-900">You donated recently</p>
                        <p class="mt-1 text-sm leading-relaxed text-gray-700">
                            Your last donation was {{ $donor->last_donation_date?->format('d M Y') }}.
                            The recommended gap is {{ $eligibility->gapDays() }} days, so
                            {{ $eligibility->countdown($donor) }}. You can still respond, but please consider
                            whether donating again so soon is safe for you.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        @if ($requests->isEmpty())
            <div class="card card-body py-16 text-center">
                <x-icon name="check-circle" class="mx-auto h-10 w-10 text-emerald-500" />
                <h2 class="mt-4 text-base font-bold text-gray-900">No matching requests right now</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm text-gray-600">
                    We will show requests here as soon as one matches your blood group and area.
                </p>
            </div>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($requests as $request)
                    <div class="card card-hover card-body flex flex-col">
                        <div class="flex items-start justify-between gap-3">
                            <x-blood-group-badge :group="$request->blood_group" />
                            @if ($request->urgency === 'Critical')
                                <span class="badge bg-brand-600 text-white">Critical</span>
                            @elseif ($request->urgency === 'Urgent')
                                <span class="badge-warning">Urgent</span>
                            @endif
                        </div>

                        <h2 class="mt-4 text-base font-bold text-gray-900">{{ $request->patient_name }}</h2>

                        <dl class="mt-3 space-y-1.5 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <x-icon name="hospital" class="h-4 w-4 shrink-0 text-gray-400" />
                                <span class="truncate">{{ $request->hospital }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-icon name="map-pin" class="h-4 w-4 shrink-0 text-gray-400" />
                                <span class="truncate">{{ $request->location }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <x-icon name="droplet" class="h-4 w-4 shrink-0 text-gray-400" />
                                <span>{{ $request->units }} unit{{ $request->units > 1 ? 's' : '' }}</span>
                            </div>
                        </dl>

                        <div class="mt-auto pt-5">
                            <a href="{{ route('requests.show', $request) }}" class="btn-primary btn-sm w-full">
                                <x-icon name="heart-handshake" class="h-4 w-4" />
                                I can donate
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($requests->hasPages())
                <div class="mt-8">{{ $requests->links() }}</div>
            @endif
        @endif
    </section>
</x-layouts.public>

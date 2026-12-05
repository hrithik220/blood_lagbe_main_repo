<x-layouts.public :title="$donor->name">
    <section class="container-page py-10">
        <a href="{{ route('donors.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 transition hover:text-brand-600">
            <x-icon name="chevron-right" class="h-4 w-4 rotate-180" />
            Back to all donors
        </a>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="card card-body">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 font-display text-2xl font-extrabold text-brand-700">
                                {{ strtoupper(mb_substr($donor->name, 0, 1)) }}
                            </span>
                            <div>
                                <h1 class="font-display text-2xl font-extrabold tracking-tight text-gray-900">{{ $donor->name }}</h1>
                                <p class="mt-1 flex items-center gap-1.5 text-sm text-gray-500">
                                    <x-icon name="map-pin" class="h-4 w-4" />
                                    {{ collect([$donor->division?->name, $donor->district?->name, $donor->upazila?->name])->filter()->implode(', ') }}
                                </p>
                            </div>
                        </div>

                        <x-blood-group-badge :group="$donor->blood_group" size="lg" />
                    </div>

                    <dl class="mt-8 grid gap-4 border-t border-gray-100 pt-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400">Availability</dt>
                            <dd class="mt-1.5">
                                @if ($donor->is_available)
                                    <span class="badge-success">
                                        <x-icon name="check" class="h-3 w-3" />
                                        Currently available
                                    </span>
                                @else
                                    <span class="badge-neutral">Not available right now</span>
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400">Donation eligibility</dt>
                            <dd class="mt-1.5">
                                <x-eligibility-badge :donor="$donor" :eligibility="$eligibility" />
                                @if ($donor->last_donation_date)
                                    <p class="mt-1.5 text-xs text-gray-500">
                                        Last donated {{ $donor->last_donation_date->format('d M Y') }}
                                    </p>
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400">Phone number</dt>
                            <dd class="mt-1.5 text-sm font-medium text-gray-900">
                                @auth
                                    @if ($donor->phone && $canViewPhone)
                                        <a href="tel:{{ $donor->phone }}" class="text-brand-600 hover:text-brand-700">{{ $donor->phone }}</a>
                                    @else
                                        <span class="text-gray-500">Kept private until an offer is accepted</span>
                                    @endif
                                @else
                                    <span class="text-gray-500">Log in to view contact details</span>
                                @endauth
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400">Area</dt>
                            <dd class="mt-1.5 text-sm font-medium text-gray-900">
                                {{ $donor->district?->name ?? 'Not set' }}
                                @if ($donor->upazila)
                                    <span class="font-normal text-gray-500">&middot; {{ $donor->upazila->name }}</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="space-y-4">
                <div class="card card-body">
                    <h2 class="text-sm font-bold text-gray-900">How to reach this donor</h2>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Contact details are only revealed once a donor accepts a blood request. Being
                        signed in is never enough on its own.
                    </p>

                    @auth
                        @if ($donor->phone && $canViewPhone)
                            <a href="tel:{{ $donor->phone }}" class="btn-primary mt-4 w-full">
                                <x-icon name="phone-call" class="h-4 w-4" />
                                Call {{ $donor->phone }}
                            </a>
                        @else
                            <a href="{{ route('requests.create') }}" class="btn-primary mt-4 w-full">
                                <x-icon name="droplet" class="h-4 w-4" />
                                Request blood
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-primary mt-4 w-full">Log in to continue</a>
                    @endauth
                </div>

                <div class="card card-body bg-gray-50/60">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-gray-900">
                        <x-icon name="shield-check" class="h-4 w-4 text-brand-600" />
                        Your privacy
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Blood Lagbe never sells contact details and never shares them without consent.
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>

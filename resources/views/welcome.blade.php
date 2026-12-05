@php
    $urgentRequests = \App\Models\BloodRequest::query()
        ->open()
        ->urgent()
        ->with(['district:id,name'])
        ->orderByRaw("CASE urgency WHEN 'Critical' THEN 0 WHEN 'Urgent' THEN 1 ELSE 2 END")
        ->limit(6)
        ->get();
@endphp

<x-layouts.public title="Find a blood donor near you">
    {{-- ------------------------------------------------------------------ --}}
    {{-- Hero --}}
    {{-- ------------------------------------------------------------------ --}}
    <section class="relative overflow-hidden bg-white">
        <div class="absolute inset-0 bg-gradient-to-b from-brand-50/70 via-white to-gray-50"></div>
        <div class="absolute -right-32 -top-32 h-[28rem] w-[28rem] rounded-full bg-brand-100/40 blur-3xl"></div>
        <div class="absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-red-50 blur-3xl"></div>

        <div class="container-page relative py-16 sm:py-20 lg:py-28">
            <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
                <div class="animate-fade-up">
                    <span class="section-eyebrow">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-brand-500"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-brand-600"></span>
                        </span>
                        Live across Bangladesh
                    </span>

                    <h1 class="mt-5 font-display text-4xl font-extrabold leading-[1.1] tracking-tight text-gray-900 sm:text-5xl lg:text-6xl">
                        The right blood,<br>
                        <span class="text-brand-600">closer than you think.</span>
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-gray-600">
                        Search verified donors in your area, respond to urgent requests, and help
                        patients across Bangladesh find the blood they need — free, fast and safe.
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('donors.index') }}" class="btn-primary">
                            <x-icon name="search" class="h-5 w-5" />
                            Find a Donor
                        </a>
                        <a href="{{ route('requests.create') }}" class="btn-secondary">
                            <x-icon name="droplet" class="h-5 w-5 text-brand-600" />
                            Request Blood
                        </a>
                    </div>

                    <div class="mt-9 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-gray-500">
                        <span class="flex items-center gap-2">
                            <x-icon name="check-circle" class="h-4 w-4 text-emerald-600" />
                            Free registration
                        </span>
                        <span class="flex items-center gap-2">
                            <x-icon name="check-circle" class="h-4 w-4 text-emerald-600" />
                            Contact hidden until accepted
                        </span>
                        <span class="flex items-center gap-2">
                            <x-icon name="check-circle" class="h-4 w-4 text-emerald-600" />
                            120-day eligibility tracked
                        </span>
                    </div>
                </div>

                {{-- Hero visual: live request card --}}
                <div class="relative animate-fade-up lg:pl-8" style="animation-delay: 120ms">
                    <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-brand-100/60 to-transparent blur-2xl"></div>

                    <div class="relative card card-body overflow-hidden p-0">
                        <div class="flex items-center justify-between border-b border-gray-100 bg-gray-50/80 px-5 py-4">
                            <div class="flex items-center gap-2">
                                <span class="relative flex h-2.5 w-2.5">
                                    <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-brand-500"></span>
                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-brand-600"></span>
                                </span>
                                <span class="text-sm font-semibold text-gray-900">Active requests</span>
                            </div>
                            <a href="{{ route('requests.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">
                                View all &rarr;
                            </a>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @forelse ($urgentRequests->take(4) as $request)
                                <a href="{{ route('requests.show', $request) }}" class="flex items-center gap-4 px-5 py-4 transition hover:bg-gray-50">
                                    <span class="blood-chip shrink-0">{{ $request->blood_group }}</span>

                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-gray-900">{{ $request->patient_name }}</p>
                                        <p class="mt-0.5 flex items-center gap-1.5 truncate text-xs text-gray-500">
                                            <x-icon name="hospital" class="h-3.5 w-3.5 shrink-0" />
                                            {{ $request->hospital }}
                                        </p>
                                    </div>

                                    <div class="shrink-0 text-right">
                                        @if ($request->urgency === 'Critical')
                                            <span class="badge bg-brand-600 text-white">Critical</span>
                                        @else
                                            <span class="badge-warning">Urgent</span>
                                        @endif
                                        <p class="mt-1 text-[11px] text-gray-400">{{ $request->units }} unit{{ $request->units > 1 ? 's' : '' }}</p>
                                    </div>
                                </a>
                            @empty
                                <div class="px-5 py-10 text-center">
                                    <x-icon name="check-circle" class="mx-auto h-8 w-8 text-emerald-500" />
                                    <p class="mt-3 text-sm font-medium text-gray-700">No urgent requests right now</p>
                                    <p class="mt-1 text-xs text-gray-500">That is good news. Check back soon.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ------------------------------------------------------------------ --}}
    {{-- Live stats --}}
    {{-- ------------------------------------------------------------------ --}}
    <section class="container-page -mt-4 pb-16">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-6">
            @foreach ([
                ['users', 'donors', $stats['donors'], 'bg-brand-50 text-brand-600'],
                ['droplet', 'requests served', $stats['fulfilled'], 'bg-blue-50 text-blue-600'],
                ['heart-handshake', 'lives helped', $stats['fulfilled'] > 0 ? $stats['fulfilled'] * 1 : 0, 'bg-emerald-50 text-emerald-600'],
                ['map-pin', 'districts covered', $stats['districts'], 'bg-amber-50 text-amber-600'],
            ] as [$icon, $label, $value, $colour])
                <div class="card card-body">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl {{ $colour }}">
                        <x-icon :name="$icon" class="h-5 w-5" />
                    </span>
                    <p class="mt-4 font-display text-3xl font-extrabold tracking-tight text-gray-900">{{ number_format($value) }}</p>
                    <p class="mt-1 text-sm text-gray-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ------------------------------------------------------------------ --}}
    {{-- How it works --}}
    {{-- ------------------------------------------------------------------ --}}
    <section class="border-y border-gray-200 bg-white py-16 sm:py-20">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center">
                <span class="section-eyebrow">How it works</span>
                <h2 class="section-title">Four steps to a life saved</h2>
                <p class="mt-4 text-base leading-relaxed text-gray-600">
                    Whether you need blood or want to give it, Blood Lagbe keeps the whole
                    process quick and transparent.
                </p>
            </div>

            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['user-check', 'Create your profile', 'Register as a donor or a requester. Donors add their blood group, location and phone number.', '1'],
                    ['search', 'Search or publish', 'Donors filter matching requests by blood group and area. Requesters publish what they need in under a minute.', '2'],
                    ['heart-handshake', 'Connect', 'A donor offers to help. The requester accepts, and only then are the contact details shared.', '3'],
                    ['award', 'Donate and record', 'The request is marked fulfilled. The donation is logged and the donor\'s next eligible date is updated.', '4'],
                ] as [$icon, $title, $body, $step])
                    <div class="card card-hover card-body relative">
                        <span class="absolute right-5 top-5 font-display text-4xl font-extrabold text-gray-100">{{ $step }}</span>
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <x-icon :name="$icon" class="h-6 w-6" />
                        </span>
                        <h3 class="mt-5 text-base font-bold text-gray-900">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $body }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ------------------------------------------------------------------ --}}
    {{-- Urgent requests --}}
    {{-- ------------------------------------------------------------------ --}}
    <section class="py-16 sm:py-20">
        <div class="container-page">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="section-eyebrow">Needs blood now</span>
                    <h2 class="section-title">Urgent requests</h2>
                </div>
                <a href="{{ route('requests.index') }}" class="btn-secondary btn-sm">
                    View all requests
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($urgentRequests as $request)
                    <a href="{{ route('requests.show', $request) }}" class="card card-hover card-body block">
                        <div class="flex items-start justify-between gap-3">
                            <span class="blood-chip">{{ $request->blood_group }}</span>

                            @if ($request->urgency === 'Critical')
                                <span class="badge bg-brand-600 text-white shadow-sm">
                                    <span class="relative flex h-1.5 w-1.5">
                                        <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-white"></span>
                                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-white"></span>
                                    </span>
                                    Critical
                                </span>
                            @else
                                <span class="badge-warning">Urgent</span>
                            @endif
                        </div>

                        <h3 class="mt-4 text-base font-bold text-gray-900">{{ $request->patient_name }}</h3>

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
                                <span>{{ $request->units }} unit{{ $request->units > 1 ? 's' : '' }} required</span>
                            </div>
                        </dl>

                        <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-4">
                            <span class="flex items-center gap-1.5 text-xs text-gray-500">
                                <x-icon name="calendar" class="h-3.5 w-3.5" />
                                Needed {{ $request->needed_by->format('d M Y') }}
                            </span>
                            <span class="text-xs font-semibold text-brand-600">View &rarr;</span>
                        </div>
                    </a>
                @empty
                    <div class="card card-body col-span-full py-14 text-center">
                        <x-icon name="check-circle" class="mx-auto h-10 w-10 text-emerald-500" />
                        <h3 class="mt-4 text-base font-bold text-gray-900">No urgent requests at the moment</h3>
                        <p class="mt-2 text-sm text-gray-600">There are no open urgent requests right now. Check the full list for pending requests.</p>
                        <a href="{{ route('requests.index') }}" class="btn-secondary btn-sm mt-6">Browse all requests</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ------------------------------------------------------------------ --}}
    {{-- Blood groups --}}
    {{-- ------------------------------------------------------------------ --}}
    <section class="border-t border-gray-200 bg-white py-16 sm:py-20">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center">
                <span class="section-eyebrow">Compatibility</span>
                <h2 class="section-title">Every blood group matters</h2>
                <p class="mt-4 text-base leading-relaxed text-gray-600">
                    Around 5% of people in Bangladesh are O negative, the blood type most often in
                    short supply. Registering as a donor of any group helps.
                </p>
            </div>

            <div class="mx-auto mt-12 grid max-w-4xl grid-cols-4 gap-3 sm:grid-cols-8 sm:gap-4">
                @foreach (config('bloodlagbe.blood_groups') as $group)
                    <a href="{{ route('donors.index', ['blood_group' => $group]) }}"
                       class="card card-hover group flex flex-col items-center gap-2 p-4">
                        <span class="blood-chip text-base transition group-hover:bg-brand-700">{{ $group }}</span>
                        <span class="text-center text-[11px] font-medium text-gray-500">
                            {{ \App\Models\BloodRequest::where('blood_group', $group)->count() }} requests
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ------------------------------------------------------------------ --}}
    {{-- CTA --}}
    {{-- ------------------------------------------------------------------ --}}
    <section class="bg-gray-900 py-16 sm:py-20">
        <div class="container-page">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-600/20 text-brand-300">
                    <x-icon name="heart" class="h-7 w-7" />
                </span>

                <h2 class="mt-6 font-display text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                    One donation can save up to three lives
                </h2>

                <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-gray-300">
                    Joining takes less than two minutes. Set your availability, and we will show
                    you the requests that match your blood group and area.
                </p>

                <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="{{ route('register') }}" class="btn-primary">
                        <x-icon name="heart-pulse" class="h-5 w-5" />
                        Become a Donor
                    </a>
                    <a href="{{ route('requests.create') }}" class="btn border border-white/20 bg-white/10 text-white hover:bg-white/15">
                        Request Blood
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>

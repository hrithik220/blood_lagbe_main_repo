<x-layouts.public title="About us">
    {{-- Hero --}}
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-16 sm:py-20">
            <div class="mx-auto max-w-3xl text-center">
                <span class="section-eyebrow">About Blood Lagbe</span>
                <h1 class="font-display text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">
                    Built to close the gap<br class="hidden sm:block"> between donors and patients
                </h1>
                <p class="mt-6 text-lg leading-relaxed text-gray-600">
                    Blood Lagbe is a blood donation platform for Bangladesh. It connects people who
                    need blood with willing donors in their own area, and keeps both sides informed
                    from the first request to the final donation.
                </p>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="container-page py-16">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-6">
            @foreach ([
                ['users', 'Registered donors', $stats['donors']],
                ['droplet', 'Requests published', $stats['requests']],
                ['award', 'Requests fulfilled', $stats['fulfilled']],
                ['map-pin', 'Districts covered', $stats['districts']],
            ] as [$icon, $label, $value])
                <div class="card card-body text-center">
                    <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                        <x-icon :name="$icon" class="h-6 w-6" />
                    </span>
                    <p class="mt-4 font-display text-3xl font-extrabold text-gray-900">{{ number_format($value) }}</p>
                    <p class="mt-1 text-sm text-gray-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Mission --}}
    <section class="border-y border-gray-200 bg-white py-16 sm:py-20">
        <div class="container-page grid gap-12 lg:grid-cols-2 lg:gap-16">
            <div>
                <span class="section-eyebrow">Why it exists</span>
                <h2 class="section-title">The problem we are solving</h2>

                <div class="mt-6 space-y-5 text-base leading-relaxed text-gray-600">
                    <p>
                        In Bangladesh, finding a matching blood donor still depends heavily on phone
                        calls, Facebook groups and personal networks. That approach fails hardest in
                        the places that need it most, because it depends on who you already know.
                    </p>
                    <p>
                        A patient in a rural upazila, or a family that has just arrived in Dhaka from
                        another district, has no network to fall back on. Time is the scarce resource,
                        and searching through contacts wastes exactly the hours that matter.
                    </p>
                    <p>
                        Blood Lagbe turns that into a search. Donors register once with their blood
                        group and location. Requests are published with the hospital and the deadline.
                        The platform does the matching, and it handles the part everyone gets wrong:
                        keeping contact details private until both sides agree.
                    </p>
                </div>
            </div>

            <div class="space-y-4">
                @foreach ([
                    ['clock', 'Speed', 'A donor sees only the requests that match their blood group and area, so responding takes seconds rather than a phone-tree.'],
                    ['shield-check', 'Privacy', 'Contact numbers are never shown publicly. They are revealed only after the requester accepts a donor\'s offer.'],
                    ['activity', 'Accuracy', 'Donors carry a 120-day gap between donations, and the platform tracks it so nobody is asked to donate too often.'],
                    ['heart-handshake', 'Accountability', 'Every fulfilled request is recorded against the donor\'s history, and every response is visible to both sides.'],
                ] as [$icon, $title, $body])
                    <div class="card card-body flex gap-4">
                        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <x-icon :name="$icon" class="h-5 w-5" />
                        </span>
                        <div>
                            <h3 class="text-base font-bold text-gray-900">{{ $title }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-gray-600">{{ $body }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How it is built --}}
    <section class="py-16 sm:py-20">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center">
                <span class="section-eyebrow">Under the hood</span>
                <h2 class="section-title">How the platform works</h2>
            </div>

            <div class="mt-12 grid gap-5 md:grid-cols-3">
                @foreach ([
                    ['search', 'Matching', 'A donor sees open requests for their blood group in their own district or division, with the most urgent first.'],
                    ['bell', 'Notifications', 'The requester is notified the moment a donor offers to help, and can accept or decline from their dashboard.'],
                    ['award', 'Fulfilment', 'When a request is fulfilled, the donation is written to the donor\'s history and their next eligible date is recalculated.'],
                ] as [$icon, $title, $body])
                    <div class="card card-hover card-body">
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

    {{-- CTA --}}
    <section class="bg-gray-900 py-16">
        <div class="container-page text-center">
            <h2 class="font-display text-3xl font-extrabold text-white">Ready to help?</h2>
            <p class="mx-auto mt-3 max-w-lg text-gray-300">
                Register as a donor, or publish a request if you need blood today.
            </p>
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ route('register') }}" class="btn-primary">Become a Donor</a>
                <a href="{{ route('requests.create') }}" class="btn border border-white/20 bg-white/10 text-white hover:bg-white/15">Request Blood</a>
            </div>
        </div>
    </section>
</x-layouts.public>

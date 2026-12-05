<x-layouts.public title="Contact">
    {{-- Hero --}}
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-16 sm:py-20">
            <div class="mx-auto max-w-2xl text-center">
                <span class="section-eyebrow">Contact</span>
                <h1 class="font-display text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">
                    Get in touch
                </h1>
                <p class="mt-6 text-lg leading-relaxed text-gray-600">
                    Questions about donating, a request that needs attention, or feedback on the
                    platform — we would like to hear from you.
                </p>
            </div>
        </div>
    </section>

    {{-- Contact cards --}}
    <section class="py-16 sm:py-20">
        <div class="container-page">
            <div class="mx-auto grid max-w-4xl gap-5 sm:grid-cols-3">
                @foreach ([
                    ['phone', 'Phone', config('bloodlagbe.contact.phone'), 'Call us for urgent matters or to speak to a coordinator.'],
                    ['mail', 'Email', config('bloodlagbe.contact.email'), 'Send us the details and we will get back to you.'],
                    ['map-pin', 'Office', config('bloodlagbe.contact.address'), 'Our coordinators work with partner hospitals and collection centres.'],
                ] as [$icon, $label, $value, $body])
                    <div class="card card-hover card-body text-center">
                        <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <x-icon :name="$icon" class="h-6 w-6" />
                        </span>
                        <h2 class="mt-4 text-sm font-semibold uppercase tracking-wider text-gray-400">{{ $label }}</h2>
                        <p class="mt-2 break-words text-base font-semibold text-gray-900">{{ $value }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $body }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Emergency notice --}}
            <div class="mx-auto mt-10 max-w-4xl">
                <div class="card card-body border-brand-200 bg-brand-50/60">
                    <div class="flex gap-4">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-600 text-white">
                            <x-icon name="alert-circle" class="h-5 w-5" />
                        </span>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">In an emergency</h3>
                            <p class="mt-1 text-sm leading-relaxed text-gray-700">
                                If someone needs blood right now, publish a request on Blood Lagbe rather
                                than waiting for a reply here. Local blood banks and hospital transfusion
                                committees remain the fastest route in a life-threatening situation.
                            </p>
                            <a href="{{ route('requests.create') }}" class="btn-primary btn-sm mt-4">Request Blood Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>

<x-layouts.public title="Donation guide">
    {{-- Hero --}}
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-16 sm:py-20">
            <div class="mx-auto max-w-3xl text-center">
                <span class="section-eyebrow">Donation guide</span>
                <h1 class="font-display text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">
                    Everything you need to know<br class="hidden sm:block"> before you donate
                </h1>
                <p class="mt-6 text-lg leading-relaxed text-gray-600">
                    Preparing well, knowing when you are eligible, and what happens afterwards.
                </p>
            </div>
        </div>
    </section>

    {{-- Eligibility --}}
    <section id="eligibility" class="scroll-mt-24 py-16 sm:py-20">
        <div class="container-page grid gap-12 lg:grid-cols-2 lg:gap-16">
            <div>
                <span class="section-eyebrow">Eligibility</span>
                <h2 class="section-title">When can you donate?</h2>

                <p class="mt-5 text-base leading-relaxed text-gray-600">
                    The single most important rule is the gap between donations. Blood needs time to
                    replenish, so a donor should wait at least
                    <strong class="font-semibold text-gray-900">{{ $gapDays }} days</strong> between
                    two donations. Blood Lagbe tracks this for you and shows a countdown on your
                    dashboard.
                </p>

                <div class="mt-8 space-y-4">
                    @foreach ([
                        ['check-circle', 'You are 18 to 60 years old', 'Donors above 60 or below 18 are not eligible.', true],
                        ['check-circle', 'You feel healthy', 'No fever, no untreated infection, and no serious chronic illness.', true],
                        ['check-circle', 'Your last donation was at least '.$gapDays.' days ago', 'This is the recommended gap between two donations.', true],
                        ['x', 'You are pregnant or have given birth recently', 'Wait at least one year after delivery before donating again.', false],
                        ['x', 'You have donated within the last '.$gapDays.' days', 'Your body has not had time to rebuild your blood volume.', false],
                        ['x', 'You have a blood-borne illness', 'HIV, hepatitis B, hepatitis C, syphilis or similar.', false],
                    ] as [$icon, $title, $body, $allowed])
                        <div class="card card-body flex gap-3.5">
                            <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full {{ $allowed ? 'bg-emerald-100 text-emerald-600' : 'bg-gray-100 text-gray-400' }}">
                                <x-icon :name="$icon" class="h-4 w-4" />
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-gray-900">{{ $title }}</h3>
                                <p class="mt-0.5 text-sm text-gray-600">{{ $body }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:pt-4">
                <div class="card overflow-hidden">
                    <div class="bg-brand-600 px-6 py-5">
                        <h3 class="font-display text-lg font-bold text-white">Your donation checklist</h3>
                        <p class="mt-1 text-sm text-red-50/90">Bring these on the day of your donation.</p>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @foreach ([
                            ['file-text', 'A valid photo ID', 'National ID, birth certificate, passport or driving licence.'],
                            ['heart', 'A light meal first', 'Eat something within three hours of donating and drink plenty of water.'],
                            ['clock', 'Plan for 30 minutes', 'Registration, screening, and the donation itself take about half an hour.'],
                            ['award', 'A valid donation card', 'Keep it. It records your blood group and the date of each donation.'],
                        ] as [$icon, $title, $body])
                            <div class="flex gap-4 px-6 py-4">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                                    <x-icon :name="$icon" class="h-5 w-5" />
                                </span>
                                <div>
                                    <h4 class="text-sm font-semibold text-gray-900">{{ $title }}</h4>
                                    <p class="mt-0.5 text-sm text-gray-600">{{ $body }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card card-body mt-6 border-brand-200 bg-brand-50/60">
                    <div class="flex gap-3">
                        <x-icon name="info" class="h-5 w-5 shrink-0 text-brand-600" />
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900">Remember to update your profile</h4>
                            <p class="mt-1 text-sm leading-relaxed text-gray-700">
                                After you donate, mark the request as fulfilled from your dashboard. Your
                                last donation date is updated automatically and your next eligible
                                date is recalculated.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- After donating --}}
    <section class="border-y border-gray-200 bg-white py-16 sm:py-20">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center">
                <span class="section-eyebrow">After your donation</span>
                <h2 class="section-title">Taking care of yourself</h2>
                <p class="mt-4 text-base leading-relaxed text-gray-600">
                    A donation is minor surgery, and a little care afterwards goes a long way.
                </p>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['clock', 'Rest for 15 minutes', 'Sit or lie down for a short while before leaving the collection centre.'],
                    ['droplet', 'Drink extra fluids', 'Water, fruit juice or milk. Avoid alcohol for at least 24 hours.'],
                    ['activity', 'Keep it light', 'Avoid heavy lifting and strenuous exercise for the rest of the day.'],
                    ['droplet', 'Watch for dizziness', 'A mild headache or tiredness is normal. Drink water and rest if you feel faint.'],
                    ['calendar', 'Mark your next date', 'Your next eligible date appears on your dashboard, so you never forget.'],
                    ['heart', 'Come back', 'Regular donors are the most valuable. Set your availability so requests reach you.'],
                ] as [$icon, $title, $body])
                    <div class="card card-hover card-body">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                            <x-icon :name="$icon" class="h-5 w-5" />
                        </span>
                        <h3 class="mt-4 text-base font-bold text-gray-900">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">{{ $body }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-16">
        <div class="container-page">
            <div class="card overflow-hidden">
                <div class="grid items-center gap-8 bg-gray-900 p-8 sm:p-12 lg:grid-cols-2">
                    <div>
                        <h2 class="font-display text-2xl font-extrabold text-white sm:text-3xl">
                            Ready to save a life?
                        </h2>
                        <p class="mt-3 leading-relaxed text-gray-300">
                            Register in two minutes, set your availability, and we will show you the
                            requests that match your blood group and area.
                        </p>
                    </div>
                    <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
                        <a href="{{ route('register') }}" class="btn-primary">Become a Donor</a>
                        <a href="{{ route('requests.index') }}" class="btn border border-white/20 bg-white/10 text-white hover:bg-white/15">Browse Requests</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>

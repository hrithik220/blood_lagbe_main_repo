<footer class="mt-auto border-t border-gray-200 bg-white">
    <div class="container-page py-12">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-1">
                <x-logo />
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-gray-600">
                    Connecting blood donors with patients in need across Bangladesh. Fast, free and built for the community.
                </p>

                <div class="mt-5 flex items-center gap-2">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                        <x-icon name="phone" class="h-4 w-4" />
                    </span>
                    <span class="text-sm text-gray-600">{{ config('bloodlagbe.contact.phone') }}</span>
                </div>

                <div class="mt-2 flex items-center gap-2">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                        <x-icon name="mail" class="h-4 w-4" />
                    </span>
                    <span class="text-sm text-gray-600">{{ config('bloodlagbe.contact.email') }}</span>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-900">Platform</h3>
                <ul class="mt-4 space-y-3">
                    <li><a href="{{ route('donors.index') }}" class="text-sm text-gray-600 transition hover:text-brand-600">Find a donor</a></li>
                    <li><a href="{{ route('requests.index') }}" class="text-sm text-gray-600 transition hover:text-brand-600">Blood requests</a></li>
                    <li><a href="{{ route('requests.create') }}" class="text-sm text-gray-600 transition hover:text-brand-600">Request blood</a></li>
                    <li><a href="{{ route('register') }}" class="text-sm text-gray-600 transition hover:text-brand-600">Become a donor</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-900">Learn</h3>
                <ul class="mt-4 space-y-3">
                    <li><a href="{{ route('about') }}" class="text-sm text-gray-600 transition hover:text-brand-600">About us</a></li>
                    <li><a href="{{ route('donation-tips') }}" class="text-sm text-gray-600 transition hover:text-brand-600">Donation guide</a></li>
                    <li><a href="{{ route('donation-tips') }}#eligibility" class="text-sm text-gray-600 transition hover:text-brand-600">Eligibility</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm text-gray-600 transition hover:text-brand-600">Contact</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-900">Stay informed</h3>
                <p class="mt-4 text-sm leading-relaxed text-gray-600">
                    Critical requests are highlighted on the homepage so nearby donors can respond quickly.
                </p>
                <a href="{{ route('requests.index', ['urgency' => 'Critical']) }}" class="btn-secondary btn-sm mt-4">
                    <x-icon name="alert-circle" class="h-4 w-4 text-brand-600" />
                    View critical requests
                </a>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-gray-200 pt-6 sm:flex-row">
            <p class="text-sm text-gray-500">
                &copy; {{ now()->year }} Blood Lagbe. Built for the people of Bangladesh.
            </p>
            <p class="text-xs text-gray-400">
                This is a portfolio project and is not affiliated with any government hospital.
            </p>
        </div>
    </div>
</footer>

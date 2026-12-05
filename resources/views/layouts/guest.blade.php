<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name', 'Blood Lagbe') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-gray-50 font-sans">
    <div class="flex min-h-screen">

        {{-- Form panel --}}
        <div class="flex w-full flex-col justify-center px-6 py-12 sm:px-10 lg:w-[52%] lg:px-16 xl:px-24">
            <div class="mx-auto w-full max-w-md">
                <a href="{{ route('home') }}" class="inline-block focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 rounded-lg">
                    <x-logo />
                </a>

                <div class="mt-8">
                    {{ $slot }}
                </div>
            </div>
        </div>

        {{-- Side panel --}}
        <div class="relative hidden overflow-hidden bg-gray-900 lg:flex lg:w-[48%]">
            <div class="absolute inset-0 bg-gradient-to-br from-brand-700 via-brand-600 to-red-800"></div>
            <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-white/5 blur-3xl"></div>

            <div class="relative z-10 flex w-full flex-col justify-center px-12 py-16 xl:px-20">
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-white/15 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-white backdrop-blur">
                    <x-icon name="heart-pulse" class="h-3.5 w-3.5" />
                    Lifesaving, together
                </span>

                <h2 class="mt-6 font-display text-4xl font-extrabold leading-tight text-white xl:text-[2.75rem]">
                    Every donation<br>
                    <span class="text-brand-200">saves a life.</span>
                </h2>

                <p class="mt-5 max-w-md text-base leading-relaxed text-red-50/90">
                    Blood Lagbe connects people who need blood with willing donors across all eight
                    divisions of Bangladesh, in real time.
                </p>

                <dl class="mt-10 grid grid-cols-2 gap-6">
                    <div>
                        <dt class="text-3xl font-extrabold text-white">8</dt>
                        <dd class="mt-1 text-sm text-red-100/80">Divisions covered</dd>
                    </div>
                    <div>
                        <dt class="text-3xl font-extrabold text-white">64</dt>
                        <dd class="mt-1 text-sm text-red-100/80">Districts mapped</dd>
                    </div>
                    <div>
                        <dt class="text-3xl font-extrabold text-white">120</dt>
                        <dd class="mt-1 text-sm text-red-100/80">Days between donations</dd>
                    </div>
                    <div>
                        <dt class="text-3xl font-extrabold text-white">24/7</dt>
                        <dd class="mt-1 text-sm text-red-100/80">Urgent requests</dd>
                    </div>
                </dl>

                <ul class="mt-10 space-y-3">
                    @foreach ([
                        ['check-circle', 'Free for donors and patients'],
                        ['check-circle', 'Contact details shared only after acceptance'],
                        ['check-circle', 'Eligibility tracked automatically'],
                    ] as [$icon, $text])
                        <li class="flex items-center gap-3 text-sm text-red-50/90">
                            <x-icon :name="$icon" class="h-5 w-5 shrink-0 text-brand-200" />
                            {{ $text }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</body>
</html>

@php
    $demoAccounts = \Database\Seeders\DemoAccountSeeder::DEMO_ACCOUNTS;
    $demoPassword = \Database\Seeders\DemoAccountSeeder::DEMO_PASSWORD;
@endphp

<x-guest-layout title="Log in">
    <div>
        <h1 class="font-display text-3xl font-extrabold tracking-tight text-gray-900">Welcome back</h1>
        <p class="mt-2 text-sm text-gray-600">
            Sign in to manage blood requests, respond to requests near you, or track your donations.
        </p>
    </div>

    @if (session('status'))
        <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- Demo accounts --}}
    <div class="mt-6 rounded-xl border border-brand-200 bg-brand-50/60 p-4">
        <div class="flex items-start gap-3">
            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-600 text-white">
                <x-icon name="info" class="h-4 w-4" />
            </span>
            <div class="min-w-0 flex-1">
                <h2 class="text-sm font-semibold text-gray-900">Try a demo account</h2>
                <p class="mt-0.5 text-xs text-gray-600">Click any role to fill the form instantly.</p>

                <div class="mt-3 space-y-1.5">
                    @foreach ($demoAccounts as $account)
                        <button type="button"
                                x-data
                                @click="document.getElementById('email').value = '{{ $account['email'] }}'; document.getElementById('password').value = '{{ $demoPassword }}'; document.getElementById('password').focus();"
                                class="flex w-full items-center justify-between gap-3 rounded-lg border border-white bg-white/70 px-3 py-2 text-left transition hover:border-brand-300 hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
                            <span class="min-w-0">
                                <span class="block truncate text-xs font-semibold text-gray-900">{{ $account['name'] }}</span>
                                <span class="block truncate text-[11px] text-gray-500">{{ $account['email'] }}</span>
                            </span>
                            <span class="shrink-0 rounded-md bg-brand-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-brand-700">
                                {{ \App\Enums\Role::label($account['role']) }}
                            </span>
                        </button>
                    @endforeach
                </div>

                <p class="mt-3 text-[11px] text-gray-500">
                    Password for every demo account:
                    <code class="rounded bg-white px-1.5 py-0.5 font-mono text-[11px] font-semibold text-gray-800">{{ $demoPassword }}</code>
                </p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('login') }}" class="mt-6">
        @csrf

        <div>
            <label for="email" class="form-label">Email address</label>
            <x-text-input id="email" class="form-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="form-error" />
        </div>

        <div class="mt-4">
            <div class="flex items-center justify-between">
                <label for="password" class="form-label">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-brand-600 hover:text-brand-700" href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                @endif
            </div>
            <x-text-input id="password" class="form-input" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="form-error" />
        </div>

        <label for="remember" class="mt-4 inline-flex items-center gap-2 text-sm text-gray-600">
            <input id="remember" type="checkbox" name="remember" class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
            Remember me on this device
        </label>

        <x-primary-button class="btn-primary mt-6 w-full">
            <x-icon name="log-out" class="h-4 w-4 rotate-180" />
            Log in
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        New to Blood Lagbe?
        <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:text-brand-700">Create an account</a>
    </p>
</x-guest-layout>

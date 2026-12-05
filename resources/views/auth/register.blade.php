<x-guest-layout title="Create your account">
    <div>
        <h1 class="font-display text-3xl font-extrabold tracking-tight text-gray-900">Create your account</h1>
        <p class="mt-2 text-sm text-gray-600">
            Join Blood Lagbe to find donors nearby or to request blood for a patient in need.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-6">
        @csrf

        <div>
            <label for="name" class="form-label">Full name</label>
            <x-text-input id="name" class="form-input" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Your full name" />
            <x-input-error :messages="$errors->get('name')" class="form-error" />
        </div>

        <div class="mt-4">
            <label for="email" class="form-label">Email address</label>
            <x-text-input id="email" class="form-input" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="form-error" />
        </div>

        {{-- Account type --}}
        <fieldset class="mt-5">
            <legend class="form-label">I want to join as</legend>

            <div class="grid gap-3 sm:grid-cols-2">
                <label for="role_user"
                       class="flex cursor-pointer flex-col rounded-xl border-2 border-gray-200 p-4 transition hover:border-brand-300 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50">
                    <span class="flex items-center gap-2">
                        <input type="radio" name="role" id="role_user" value="user"
                               class="border-gray-300 text-brand-600 focus:ring-brand-500"
                               @checked(old('role', 'user') === 'user')>
                        <span class="text-sm font-bold text-gray-900">Requester</span>
                    </span>
                    <span class="mt-1.5 pl-6 text-xs leading-relaxed text-gray-600">
                        I need blood for a patient and want to publish a request.
                    </span>
                </label>

                <label for="role_donor"
                       class="flex cursor-pointer flex-col rounded-xl border-2 border-gray-200 p-4 transition hover:border-brand-300 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50">
                    <span class="flex items-center gap-2">
                        <input type="radio" name="role" id="role_donor" value="donor"
                               class="border-gray-300 text-brand-600 focus:ring-brand-500"
                               @checked(old('role') === 'donor')>
                        <span class="text-sm font-bold text-gray-900">Donor</span>
                    </span>
                    <span class="mt-1.5 pl-6 text-xs leading-relaxed text-gray-600">
                        I am willing to donate and want to be matched with requests.
                    </span>
                </label>
            </div>

            <x-input-error :messages="$errors->get('role')" class="form-error" />
        </fieldset>

        <div class="mt-4">
            <label for="password" class="form-label">Password</label>
            <x-text-input id="password" class="form-input" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="form-error" />
        </div>

        <div class="mt-4">
            <label for="password_confirmation" class="form-label">Confirm password</label>
            <x-text-input id="password_confirmation" class="form-input" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="form-error" />
        </div>

        <x-primary-button class="btn-primary mt-6 w-full">
            Create my account
        </x-primary-button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:text-brand-700">Log in</a>
    </p>
</x-guest-layout>

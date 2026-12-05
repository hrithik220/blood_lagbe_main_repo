@php
    $currentUser = Auth::user();
    $unreadCount = $currentUser ? $currentUser->unreadNotifications()->count() : 0;
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-gray-200/80 bg-white/90 backdrop-blur-lg">
    <div class="container-page">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-8">
                <x-logo :href="route('home')" />

                <div class="hidden items-center gap-1 lg:flex">
                    <a href="{{ route('donors.index') }}"
                       class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('donors.*') ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        Find a Donor
                    </a>

                    <a href="{{ route('requests.index') }}"
                       class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('requests.*') ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        Blood Requests
                    </a>

                    @auth
                        @if ($currentUser->isDonor())
                            <a href="{{ route('donor.requests') }}"
                               class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('donor.requests') ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                                Matching Requests
                            </a>
                        @endif
                    @endauth

                    <a href="{{ route('about') }}"
                       class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('about') ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        About
                    </a>

                    <a href="{{ route('donation-tips') }}"
                       class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('donation-tips') ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        Donation Guide
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @guest
                    <a href="{{ route('login') }}"
                       class="hidden rounded-lg px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-100 sm:inline-flex">
                        Log in
                    </a>

                    <a href="{{ route('register') }}" class="btn-primary btn-sm">
                        Get Started
                    </a>
                @else
                    {{-- Notifications bell --}}
                    <a href="{{ route('notifications.index') }}"
                       class="relative rounded-lg p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-900"
                       aria-label="Notifications">
                        <x-icon name="bell" class="h-5 w-5" />
                        @if ($unreadCount > 0)
                            <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-brand-600 px-1 text-[10px] font-bold text-white">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </a>

                    <div class="hidden sm:block">
                        <x-dropdown align="right" width="56">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 transition hover:border-gray-300 hover:bg-gray-50">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-100 text-xs font-bold text-brand-700">
                                        {{ strtoupper(mb_substr($currentUser->name, 0, 1)) }}
                                    </span>
                                    <span class="max-w-[9rem] truncate">{{ $currentUser->name }}</span>
                                    <x-icon name="chevron-down" class="h-4 w-4 text-gray-400" />
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-3 py-2 text-xs font-semibold uppercase tracking-wide text-gray-400">
                                    {{ \App\Enums\Role::label($currentUser->role) }}
                                </div>

                                <x-dropdown-link :href="route('dashboard')">
                                    <span class="flex items-center gap-2"><x-icon name="layout-dashboard" class="h-4 w-4" /> Dashboard</span>
                                </x-dropdown-link>

                                @if ($currentUser->isDonor())
                                    <x-dropdown-link :href="route('donor.profile.edit')">
                                        <span class="flex items-center gap-2"><x-icon name="user" class="h-4 w-4" /> Donor Profile</span>
                                    </x-dropdown-link>
                                @endif

                                <x-dropdown-link :href="route('profile.edit')">
                                    <span class="flex items-center gap-2"><x-icon name="user-check" class="h-4 w-4" /> Account Settings</span>
                                </x-dropdown-link>

                                @if ($currentUser->isAdmin())
                                    <x-dropdown-link :href="route('admin.dashboard')">
                                        <span class="flex items-center gap-2"><x-icon name="shield-check" class="h-4 w-4" /> Admin Panel</span>
                                    </x-dropdown-link>
                                @endif

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                        <span class="flex items-center gap-2"><x-icon name="log-out" class="h-4 w-4" /> Log Out</span>
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @endguest

                <button @click="open = ! open"
                        class="inline-flex items-center justify-center rounded-lg p-2 text-gray-500 transition hover:bg-gray-100 lg:hidden"
                        aria-label="Toggle navigation">
                    <x-icon name="menu" class="h-6 w-6" />
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile navigation --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-gray-200 bg-white lg:hidden">
        <div class="container-page space-y-1 py-4">
            <a href="{{ route('donors.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Find a Donor</a>
            <a href="{{ route('requests.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Blood Requests</a>

            @auth
                @if ($currentUser->isDonor())
                    <a href="{{ route('donor.requests') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Matching Requests</a>
                @endif
                <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Dashboard</a>
                @if ($currentUser->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Admin Panel</a>
                @endif
                <a href="{{ route('notifications.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">
                    Notifications
                    @if ($unreadCount > 0)
                        <span class="ml-1 inline-flex items-center rounded-full bg-brand-600 px-1.5 text-[10px] font-bold text-white">{{ $unreadCount }}</span>
                    @endif
                </a>
                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Account Settings</a>
            @else
                <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100">Log in</a>
            @endguest
        </div>
    </div>
</nav>

<x-layouts.public title="Admin panel">
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="section-eyebrow">Administration</span>
                    <h1 class="font-display text-3xl font-extrabold tracking-tight text-gray-900">
                        Admin panel
                    </h1>
                    <p class="mt-2 text-sm text-gray-600">
                        Platform statistics, donor approvals, user management and request moderation.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.users') }}" class="btn-secondary btn-sm">
                        <x-icon name="users" class="h-4 w-4" />
                        Manage users
                    </a>
                    <a href="{{ route('admin.requests') }}" class="btn-secondary btn-sm">
                        <x-icon name="clipboard-list" class="h-4 w-4" />
                        Moderate requests
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="container-page py-10">
        {{-- Totals --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-6">
            @foreach ([
                ['users', 'Donors', $totals['donors'], 'bg-brand-50 text-brand-600'],
                ['user-check', 'Requesters', $totals['users'], 'bg-blue-50 text-blue-600'],
                ['clipboard-list', 'Requests', $totals['requests'], 'bg-amber-50 text-amber-600'],
                ['award', 'Fulfilled', $totals['fulfilled'], 'bg-emerald-50 text-emerald-600'],
                ['droplet', 'Donations', $totals['donations'], 'bg-cyan-50 text-cyan-600'],
                ['heart-handshake', 'Responses', $totals['responses'], 'bg-purple-50 text-purple-600'],
            ] as [$icon, $label, $value, $colour])
                <div class="card card-body">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl {{ $colour }}">
                        <x-icon :name="$icon" class="h-5 w-5" />
                    </span>
                    <p class="mt-3 font-display text-2xl font-extrabold text-gray-900">{{ number_format($value) }}</p>
                    <p class="mt-0.5 text-xs text-gray-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>

        @if ($pendingApprovals > 0)
            <div class="card mt-6 card-body border-amber-200 bg-amber-50/50">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                            <x-icon name="user-check" class="h-5 w-5" />
                        </span>
                        <div>
                            <h2 class="text-base font-bold text-gray-900">
                                {{ $pendingApprovals }} donor{{ $pendingApprovals === 1 ? '' : 's' }} waiting for approval
                            </h2>
                            <p class="mt-0.5 text-sm text-gray-700">New donors need your approval before they appear in the directory.</p>
                        </div>
                    </div>

                    <a href="{{ route('admin.users', ['role' => 'donor']) }}" class="btn-primary btn-sm">Review donors</a>
                </div>
            </div>
        @endif

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            {{-- Blood group chart --}}
            <div class="card card-body">
                <h2 class="flex items-center gap-2 text-base font-bold text-gray-900">
                    <x-icon name="activity" class="h-4 w-4 text-brand-600" />
                    Donors by blood group
                </h2>

                @php
                    $maxDonors = max(1, max($donorsByBloodGroup));
                @endphp

                <div class="mt-5 space-y-3">
                    @foreach ($donorsByBloodGroup as $group => $count)
                        <div class="flex items-center gap-3">
                            <span class="w-9 shrink-0 text-sm font-bold text-gray-900">{{ $group }}</span>
                            <div class="h-7 flex-1 overflow-hidden rounded-lg bg-gray-100">
                                <div class="flex h-full items-center rounded-lg bg-brand-500 transition-all"
                                     style="width: {{ round(($count / $maxDonors) * 100) }}%">
                                    <span class="px-2 text-xs font-bold text-white">{{ $count }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <p class="mt-5 border-t border-gray-100 pt-4 text-xs text-gray-500">
                    The rarest blood groups matter most. O negative is always in the shortest supply.
                </p>
            </div>

            {{-- Request status chart --}}
            <div class="card card-body">
                <h2 class="flex items-center gap-2 text-base font-bold text-gray-900">
                    <x-icon name="clipboard-list" class="h-4 w-4 text-brand-600" />
                    Requests by status
                </h2>

                @php
                    $statusColours = [
                        'Pending' => 'bg-amber-500',
                        'Approved' => 'bg-blue-500',
                        'Fulfilled' => 'bg-emerald-500',
                        'Cancelled' => 'bg-gray-400',
                        'Expired' => 'bg-gray-300',
                    ];
                    $maxRequests = max(1, max($requestsByStatus));
                @endphp

                <div class="mt-5 space-y-3">
                    @foreach ($requestsByStatus as $status => $count)
                        <div class="flex items-center gap-3">
                            <span class="w-20 shrink-0 text-sm font-medium text-gray-700">{{ $status }}</span>
                            <div class="h-7 flex-1 overflow-hidden rounded-lg bg-gray-100">
                                <div class="flex h-full items-center rounded-lg {{ $statusColours[$status] ?? 'bg-gray-400' }} transition-all"
                                     style="width: {{ round(($count / $maxRequests) * 100) }}%">
                                    <span class="px-2 text-xs font-bold text-white">{{ $count }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            {{-- Recent requests --}}
            <div class="card card-body">
                <div class="flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-base font-bold text-gray-900">
                        <x-icon name="clipboard-list" class="h-4 w-4 text-brand-600" />
                        Recent requests
                    </h2>
                    <a href="{{ route('admin.requests') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">See all &rarr;</a>
                </div>

                @if ($recentRequests->isEmpty())
                    <p class="mt-4 text-sm text-gray-600">No requests have been published yet.</p>
                @else
                    <ul class="mt-4 space-y-3">
                        @foreach ($recentRequests as $request)
                            <li class="flex items-start justify-between gap-3 border-b border-gray-100 pb-3 last:border-0 last:pb-0">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-gray-900">
                                        <a href="{{ route('requests.show', $request) }}" class="hover:text-brand-600">{{ $request->patient_name }}</a>
                                    </p>
                                    <p class="mt-0.5 truncate text-xs text-gray-500">
                                        {{ $request->requester?->name }} &middot; {{ $request->hospital }}
                                    </p>
                                </div>
                                <span class="badge shrink-0 {{ match ($request->status) {
                                    'Fulfilled' => 'badge-success',
                                    'Cancelled', 'Expired' => 'badge-neutral',
                                    default => 'badge-brand',
                                } }}">
                                    {{ $request->statusLabel() }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Recent users --}}
            <div class="card card-body">
                <div class="flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-base font-bold text-gray-900">
                        <x-icon name="users" class="h-4 w-4 text-brand-600" />
                        Recent users
                    </h2>
                    <a href="{{ route('admin.users') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">See all &rarr;</a>
                </div>

                @if ($recentUsers->isEmpty())
                    <p class="mt-4 text-sm text-gray-600">No users have registered yet.</p>
                @else
                    <ul class="mt-4 space-y-3">
                        @foreach ($recentUsers as $user)
                            <li class="flex items-center justify-between gap-3 border-b border-gray-100 pb-3 last:border-0 last:pb-0">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-xs font-bold text-brand-700">
                                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                        <p class="truncate text-xs text-gray-500">{{ $user->email }}</p>
                                    </div>
                                </div>
                                <span class="badge shrink-0 {{ $user->isBanned() ? 'bg-red-100 text-red-700' : 'badge-neutral' }}">
                                    {{ $user->isBanned() ? 'Banned' : \App\Enums\Role::label($user->role) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>
</x-layouts.public>

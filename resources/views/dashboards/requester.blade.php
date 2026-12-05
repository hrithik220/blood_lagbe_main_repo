<x-layouts.public title="My requests">
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="section-eyebrow">My requests</span>
                    <h1 class="font-display text-3xl font-extrabold tracking-tight text-gray-900">
                        Your blood requests
                    </h1>
                    <p class="mt-2 text-sm text-gray-600">
                        Track every request you have published and the donors who responded.
                    </p>
                </div>

                <a href="{{ route('requests.create') }}" class="btn-primary">
                    <x-icon name="droplet" class="h-5 w-5" />
                    New request
                </a>
            </div>
        </div>
    </section>

    <section class="container-page py-10">
        {{-- Stats --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([
                ['clipboard-list', 'Total requests', $counts['total']],
                ['clock', 'Still open', $counts['open']],
                ['award', 'Fulfilled', $counts['fulfilled']],
                ['users', 'Donor responses', $counts['responses']],
            ] as [$icon, $label, $value])
                <div class="card card-body">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                        <x-icon :name="$icon" class="h-5 w-5" />
                    </span>
                    <p class="mt-3 font-display text-2xl font-extrabold text-gray-900">{{ $value }}</p>
                    <p class="mt-0.5 text-xs text-gray-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>

        {{-- Pending responses --}}
        @if ($pendingResponses->isNotEmpty())
            <div class="card mt-6 card-body border-brand-200 bg-brand-50/40">
                <h2 class="flex items-center gap-2 text-base font-bold text-gray-900">
                    <x-icon name="bell" class="h-4 w-4 text-brand-600" />
                    Donors waiting for your response
                    <span class="badge bg-brand-600 text-white">{{ $pendingResponses->count() }}</span>
                </h2>

                <ul class="mt-4 space-y-3">
                    @foreach ($pendingResponses as $response)
                        <li class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-white bg-white p-4">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 font-display text-sm font-extrabold text-brand-700">
                                    {{ strtoupper(mb_substr($response->donor?->name ?? '?', 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-gray-900">{{ $response->donor?->name ?? 'A donor' }}</p>
                                    <p class="mt-0.5 truncate text-xs text-gray-500">
                                        Offered to donate {{ $response->bloodRequest?->blood_group }} for
                                        {{ $response->bloodRequest?->patient_name }} at {{ $response->bloodRequest?->hospital }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex shrink-0 gap-2">
                                <form method="POST" action="{{ route('requests.responses.accept', [$response->bloodRequest, $response]) }}">
                                    @csrf
                                    <button type="submit" class="btn-primary btn-sm">
                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                        Accept
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('requests.responses.decline', [$response->bloodRequest, $response]) }}">
                                    @csrf
                                    <button type="submit" class="btn-secondary btn-sm">Decline</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Request list --}}
        <div class="card mt-6 card-body">
            <h2 class="text-base font-bold text-gray-900">All your requests</h2>

            @if ($requests->isEmpty())
                <div class="mt-5 rounded-xl border border-dashed border-gray-200 py-14 text-center">
                    <x-icon name="clipboard-list" class="mx-auto h-9 w-9 text-gray-300" />
                    <p class="mt-3 text-sm font-medium text-gray-700">You have not published any requests yet</p>
                    <p class="mt-1 text-xs text-gray-500">Publish a request and matching donors will be able to help.</p>
                    <a href="{{ route('requests.create') }}" class="btn-primary btn-sm mt-6">Publish a request</a>
                </div>
            @else
                <div class="mt-5 space-y-3">
                    @foreach ($requests as $request)
                        <a href="{{ route('requests.show', $request) }}"
                           class="block rounded-xl border border-gray-200 p-4 transition hover:border-brand-300 hover:bg-brand-50/30">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="flex min-w-0 items-start gap-3">
                                    <x-blood-group-badge :group="$request->blood_group" />
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-gray-900">{{ $request->patient_name }}</p>
                                        <p class="mt-0.5 flex items-center gap-1.5 truncate text-xs text-gray-500">
                                            <x-icon name="hospital" class="h-3.5 w-3.5 shrink-0" />
                                            {{ $request->hospital }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex shrink-0 items-center gap-2">
                                    <span class="badge {{ match ($request->status) {
                                        'Fulfilled' => 'badge-success',
                                        'Cancelled', 'Expired' => 'badge-neutral',
                                        default => 'badge-brand',
                                    } }}">
                                        {{ $request->statusLabel() }}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        {{ $request->responses_count }} response{{ $request->responses_count === 1 ? '' : 's' }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if ($requests->hasPages())
                    <div class="mt-5">{{ $requests->links() }}</div>
                @endif
            @endif
        </div>
    </section>
</x-layouts.public>

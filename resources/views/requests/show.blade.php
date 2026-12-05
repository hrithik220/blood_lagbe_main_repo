<x-layouts.public :title="'Request for '.$request->patient_name">
    <section class="container-page py-8">
        <a href="{{ route('requests.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 transition hover:text-brand-600">
            <x-icon name="chevron-right" class="h-4 w-4 rotate-180" />
            Back to all requests
        </a>

        <div class="mt-5 grid gap-6 lg:grid-cols-3">
            {{-- Main detail --}}
            <div class="lg:col-span-2">
                <div class="card card-body">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <x-blood-group-badge :group="$request->blood_group" size="lg" />

                            <div>
                                <h1 class="font-display text-2xl font-extrabold tracking-tight text-gray-900">
                                    {{ $request->patient_name }}
                                </h1>
                                <p class="mt-1 text-sm text-gray-500">
                                    Published {{ $request->created_at->diffForHumans() }}
                                    @if ($request->requester)
                                        by {{ $request->requester->name }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-col items-end gap-2">
                            @if ($request->urgency === 'Critical')
                                <span class="badge bg-brand-600 text-white shadow-sm">
                                    <span class="relative flex h-1.5 w-1.5">
                                        <span class="absolute inline-flex h-full w-full animate-pulse-ring rounded-full bg-white"></span>
                                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-white"></span>
                                    </span>
                                    Critical
                                </span>
                            @elseif ($request->urgency === 'Urgent')
                                <span class="badge-warning">Urgent</span>
                            @else
                                <span class="badge-neutral">Normal</span>
                            @endif

                            <span class="badge {{ match ($request->status) {
                                'Fulfilled' => 'badge-success',
                                'Cancelled', 'Expired' => 'badge-neutral',
                                default => 'badge-brand',
                            } }}">
                                {{ $request->statusLabel() }}
                            </span>
                        </div>
                    </div>

                    <dl class="mt-8 grid gap-5 border-t border-gray-100 pt-6 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400">Hospital</dt>
                            <dd class="mt-1.5 flex items-center gap-2 text-sm font-medium text-gray-900">
                                <x-icon name="hospital" class="h-4 w-4 shrink-0 text-gray-400" />
                                {{ $request->hospital }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400">Location</dt>
                            <dd class="mt-1.5 flex items-center gap-2 text-sm font-medium text-gray-900">
                                <x-icon name="map-pin" class="h-4 w-4 shrink-0 text-gray-400" />
                                {{ $request->location }}
                                @if ($request->district)
                                    <span class="font-normal text-gray-500">&middot; {{ $request->district->name }}</span>
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400">Units needed</dt>
                            <dd class="mt-1.5 flex items-center gap-2 text-sm font-medium text-gray-900">
                                <x-icon name="droplet" class="h-4 w-4 shrink-0 text-gray-400" />
                                {{ $request->units }} unit{{ $request->units > 1 ? 's' : '' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400">Needed by</dt>
                            <dd class="mt-1.5 flex items-center gap-2 text-sm font-medium text-gray-900">
                                <x-icon name="calendar" class="h-4 w-4 shrink-0 text-gray-400" />
                                {{ $request->needed_by->format('d M Y') }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400">Contact number</dt>
                            <dd class="mt-1.5 flex items-center gap-2 text-sm font-medium text-gray-900">
                                <x-icon name="phone" class="h-4 w-4 shrink-0 text-gray-400" />
                                @if ($revealContacts)
                                    <a href="tel:{{ $request->contact_number }}" class="text-brand-600 hover:text-brand-700">{{ $request->contact_number }}</a>
                                @else
                                    <span class="flex items-center gap-1.5 text-gray-500">
                                        <x-icon name="eye-off" class="h-4 w-4" />
                                        Visible to the accepted donor
                                    </span>
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400">Responses</dt>
                            <dd class="mt-1.5 flex items-center gap-2 text-sm font-medium text-gray-900">
                                <x-icon name="users" class="h-4 w-4 shrink-0 text-gray-400" />
                                {{ $request->responses->count() }} donor{{ $request->responses->count() === 1 ? '' : 's' }} responded
                            </dd>
                        </div>
                    </dl>

                    @if ($request->notes)
                        <div class="mt-6 rounded-xl bg-gray-50 p-4">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-400">Notes</h3>
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-gray-700">{{ $request->notes }}</p>
                        </div>
                    @endif
                </div>

                {{-- Responses --}}
                <div class="card mt-6 card-body">
                    <h2 class="flex items-center gap-2 text-base font-bold text-gray-900">
                        <x-icon name="users" class="h-4 w-4 text-brand-600" />
                        Donor responses
                    </h2>

                    @if ($request->responses->isEmpty())
                        <div class="mt-4 rounded-xl border border-dashed border-gray-200 py-10 text-center">
                            <x-icon name="users" class="mx-auto h-8 w-8 text-gray-300" />
                            <p class="mt-3 text-sm font-medium text-gray-700">No donors have responded yet</p>
                            <p class="mt-1 text-xs text-gray-500">
                                {{ $isOwner ? 'Matching donors in your area can see this request.' : 'Donors matching this blood group and area will see it.' }}
                            </p>
                        </div>
                    @else
                        <ul class="mt-4 space-y-3">
                            @foreach ($request->responses as $response)
                                <li class="rounded-xl border border-gray-200 p-4">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 font-display text-sm font-extrabold text-brand-700">
                                                {{ strtoupper(mb_substr($response->donor?->name ?? '?', 0, 1)) }}
                                            </span>
                                            <div>
                                                <p class="text-sm font-bold text-gray-900">
                                                    {{ $response->donor?->name ?? 'A donor' }}
                                                    @if ($response->donor)
                                                        <x-blood-group-badge :group="$response->donor->blood_group" size="sm" class="ml-1 align-middle" />
                                                    @endif
                                                </p>
                                                <p class="mt-0.5 text-xs text-gray-500">
                                                    Responded {{ $response->responded_at?->diffForHumans() ?? 'recently' }}
                                                </p>
                                            </div>
                                        </div>

                                        <span class="badge {{ match ($response->status) {
                                            'accepted' => 'badge-success',
                                            'declined', 'withdrawn' => 'badge-neutral',
                                            default => 'badge-brand',
                                        } }}">
                                            {{ ucfirst($response->status) }}
                                        </span>
                                    </div>

                                    @if ($response->message)
                                        <p class="mt-3 rounded-lg bg-gray-50 p-3 text-sm italic text-gray-700">
                                            "{{ $response->message }}"
                                        </p>
                                    @endif

                                    {{-- Revealed contact details --}}
                                    @if ($response->status === 'accepted')
                                        <div class="mt-3 grid gap-3 rounded-lg border border-emerald-200 bg-emerald-50 p-3 sm:grid-cols-2">
                                            @if ($revealContacts)
                                                <div>
                                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-700">Donor phone</p>
                                                    <a href="tel:{{ $response->donor?->phone }}" class="mt-0.5 block text-sm font-bold text-gray-900">
                                                        {{ $response->donor?->phone ?? 'Not provided' }}
                                                    </a>
                                                </div>
                                                <div>
                                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-700">Requester phone</p>
                                                    <a href="tel:{{ $request->contact_number }}" class="mt-0.5 block text-sm font-bold text-gray-900">
                                                        {{ $request->contact_number }}
                                                    </a>
                                                </div>
                                            @else
                                                <p class="text-sm text-emerald-800">
                                                    The donor has been accepted. Contact details are shared privately between the two of you.
                                                </p>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- Requester actions --}}
                                    @if ($isOwner && $response->status === 'offered')
                                        <div class="mt-3 flex flex-wrap gap-2">
                                            <form method="POST" action="{{ route('requests.responses.accept', [$request, $response]) }}">
                                                @csrf
                                                <button type="submit" class="btn-primary btn-sm">
                                                    <x-icon name="check" class="h-3.5 w-3.5" />
                                                    Accept this donor
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('requests.responses.decline', [$request, $response]) }}">
                                                @csrf
                                                <button type="submit" class="btn-secondary btn-sm">Decline</button>
                                            </form>
                                        </div>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-4">
                {{-- Donor action --}}
                @if ($canRespond)
                    <div class="card card-body border-brand-200 bg-brand-50/50">
                        <h2 class="flex items-center gap-2 text-sm font-bold text-gray-900">
                            <x-icon name="heart-pulse" class="h-4 w-4 text-brand-600" />
                            You can help
                        </h2>

                        <p class="mt-2 text-sm leading-relaxed text-gray-700">
                            You are a {{ $request->blood_group }} donor{{ auth()->user()->district ? ' in '.auth()->user()->district->name : '' }}.
                            Let {{ $request->patient_name }} know you can donate.
                        </p>

                        @if ($myResponse && $myResponse->status === 'offered')
                            <div class="mt-4 rounded-xl border border-brand-200 bg-white p-3">
                                <p class="flex items-center gap-2 text-sm font-medium text-gray-800">
                                    <x-icon name="clock" class="h-4 w-4 text-amber-500" />
                                    Your offer is awaiting a response
                                </p>
                                <form method="POST" action="{{ route('requests.responses.withdraw', [$request, $myResponse]) }}" class="mt-3">
                                    @csrf
                                    <button type="submit" class="btn-secondary btn-sm">Withdraw offer</button>
                                </form>
                            </div>
                        @elseif ($myResponse && $myResponse->status === 'accepted')
                            <div class="mt-4 rounded-xl border border-emerald-200 bg-white p-3">
                                <p class="flex items-center gap-2 text-sm font-medium text-gray-800">
                                    <x-icon name="check-circle" class="h-4 w-4 text-emerald-600" />
                                    Your offer was accepted
                                </p>
                                @if ($revealContacts)
                                    <p class="mt-2 text-sm text-gray-700">
                                        Contact {{ $request->requester?->name }} on
                                        <a href="tel:{{ $request->contact_number }}" class="font-semibold text-brand-600">{{ $request->contact_number }}</a>
                                    </p>
                                @endif
                            </div>
                        @else
                            <form method="POST" action="{{ route('requests.respond', $request) }}" class="mt-4">
                                @csrf
                                <textarea name="message" rows="3" class="form-input" placeholder="Optional message, for example when you can donate."></textarea>
                                <button type="submit" class="btn-primary mt-3 w-full">
                                    <x-icon name="heart-handshake" class="h-4 w-4" />
                                    I can donate
                                </button>
                            </form>
                        @endif
                    </div>
                @endif

                {{-- Owner actions --}}
                @if ($isOwner || $isAdmin)
                    <div class="card card-body">
                        <h2 class="text-sm font-bold text-gray-900">Manage this request</h2>

                        <div class="mt-3 space-y-2">
                            @if ($request->status === 'Pending')
                                <form method="POST" action="{{ route('requests.approve', $request) }}">
                                    @csrf
                                    <button type="submit" class="btn-secondary btn-sm w-full">
                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                        Approve request
                                    </button>
                                </form>
                            @endif

                            @if ($request->isOpen())
                                <form method="POST" action="{{ route('requests.fulfil', $request) }}">
                                    @csrf
                                    <button type="submit" class="btn-primary btn-sm w-full">
                                        <x-icon name="award" class="h-3.5 w-3.5" />
                                        Mark as fulfilled
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('requests.cancel', $request) }}">
                                    @csrf
                                    <button type="submit" class="btn-secondary btn-sm w-full">Cancel request</button>
                                </form>

                                <a href="{{ route('requests.edit', $request) }}" class="btn-secondary btn-sm w-full">Edit details</a>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Guest prompt --}}
                @guest
                    <div class="card card-body">
                        <h2 class="text-sm font-bold text-gray-900">Want to help?</h2>
                        <p class="mt-2 text-sm leading-relaxed text-gray-600">
                            Register as a donor to offer your blood for requests like this one.
                        </p>
                        <a href="{{ route('register') }}" class="btn-primary mt-4 w-full">Become a donor</a>
                        <a href="{{ route('login') }}" class="btn-secondary mt-2 w-full">Log in</a>
                    </div>
                @endguest

                <div class="card card-body bg-gray-50/60">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-gray-900">
                        <x-icon name="shield-check" class="h-4 w-4 text-brand-600" />
                        Privacy
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600">
                        Contact numbers are revealed only after a donor's offer is accepted, and are
                        never shown to anyone else.
                    </p>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.public>

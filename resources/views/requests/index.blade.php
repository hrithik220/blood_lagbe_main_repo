<x-layouts.public title="Blood requests">
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-12">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <span class="section-eyebrow">Open requests</span>
                    <h1 class="font-display text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                        Blood requests
                    </h1>
                    <p class="mt-3 text-base leading-relaxed text-gray-600">
                        Every request below is live. Donors can offer to help directly from a request.
                    </p>
                </div>

                @auth
                    <a href="{{ route('requests.create') }}" class="btn-primary">
                        <x-icon name="droplet" class="h-5 w-5" />
                        Request Blood
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary">
                        <x-icon name="droplet" class="h-5 w-5" />
                        Request Blood
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <section class="container-page py-10">
        <div class="grid gap-8 lg:grid-cols-[320px_1fr]">
            <aside>
                <div class="card sticky top-24 card-body">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-gray-900">
                        <x-icon name="filter" class="h-4 w-4 text-brand-600" />
                        Filter requests
                    </h2>

                    <form method="GET" action="{{ route('requests.index') }}" class="mt-4 space-y-4">
                        <div>
                            <label for="search" class="form-label">Search</label>
                            <input id="search" name="search" type="search" value="{{ $filters['search'] }}"
                                   class="form-input" placeholder="Patient, hospital or area">
                        </div>

                        <div>
                            <label for="blood_group" class="form-label">Blood group</label>
                            <select id="blood_group" name="blood_group" class="form-select">
                                <option value="">All blood groups</option>
                                @foreach ($bloodGroups as $group)
                                    <option value="{{ $group }}" @selected($filters['blood_group'] === $group)>{{ $group }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="urgency" class="form-label">Urgency</label>
                            <select id="urgency" name="urgency" class="form-select">
                                <option value="">Any urgency</option>
                                @foreach ($urgencyLevels as $level)
                                    <option value="{{ $level }}" @selected($filters['urgency'] === $level)>{{ $level }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="">Any status</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="district_id" class="form-label">District</label>
                            <select id="district_id" name="district_id" class="form-select">
                                <option value="">All districts</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district->id }}" @selected($filters['district_id'] === $district->id)>{{ $district->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <x-primary-button class="btn-primary w-full">
                            <x-icon name="search" class="h-4 w-4" />
                            Apply filters
                        </x-primary-button>

                        <a href="{{ route('requests.index') }}" class="block text-center text-xs font-medium text-gray-500 hover:text-brand-600">
                            Clear all filters
                        </a>
                    </form>
                </div>
            </aside>

            <div>
                <p class="text-sm text-gray-600">
                    <span class="font-semibold text-gray-900">{{ $requests->total() }}</span>
                    {{ Str::plural('request', $requests->total()) }} found
                </p>

                <div class="mt-5 space-y-4">
                    @forelse ($requests as $request)
                        <div class="card card-hover card-body">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div class="flex min-w-0 flex-1 items-start gap-4">
                                    <x-blood-group-badge :group="$request->blood_group" size="lg" />

                                    <div class="min-w-0">
                                        <h3 class="truncate text-base font-bold text-gray-900">
                                            <a href="{{ route('requests.show', $request) }}" class="hover:text-brand-600">{{ $request->patient_name }}</a>
                                        </h3>

                                        <dl class="mt-1.5 space-y-1 text-sm text-gray-600">
                                            <div class="flex items-center gap-2">
                                                <x-icon name="hospital" class="h-4 w-4 shrink-0 text-gray-400" />
                                                <span class="truncate">{{ $request->hospital }}</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <x-icon name="map-pin" class="h-4 w-4 shrink-0 text-gray-400" />
                                                <span class="truncate">{{ $request->location }}</span>
                                            </div>
                                        </dl>
                                    </div>
                                </div>

                                <div class="flex shrink-0 flex-col items-end gap-2">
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

                                    <span class="badge {{ $request->status === 'Fulfilled' ? 'badge-success' : ($request->status === 'Cancelled' || $request->status === 'Expired' ? 'badge-neutral' : 'badge-brand') }}">
                                        {{ $request->statusLabel() }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-4">
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-gray-500">
                                    <span class="flex items-center gap-1.5">
                                        <x-icon name="droplet" class="h-3.5 w-3.5" />
                                        {{ $request->units }} unit{{ $request->units > 1 ? 's' : '' }}
                                    </span>
                                    <span class="flex items-center gap-1.5">
                                        <x-icon name="calendar" class="h-3.5 w-3.5" />
                                        Needed {{ $request->needed_by->format('d M Y') }}
                                    </span>
                                    <span class="flex items-center gap-1.5">
                                        <x-icon name="users" class="h-3.5 w-3.5" />
                                        {{ $request->responses()->count() }} response{{ $request->responses()->count() === 1 ? '' : 's' }}
                                    </span>
                                </div>

                                <a href="{{ route('requests.show', $request) }}"
                                   class="text-xs font-semibold text-brand-600 hover:text-brand-700">
                                    View request &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="card card-body py-16 text-center">
                            <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                                <x-icon name="clipboard-list" class="h-6 w-6" />
                            </span>
                            <h3 class="mt-4 text-base font-bold text-gray-900">No requests matched your filters</h3>
                            <p class="mx-auto mt-2 max-w-sm text-sm text-gray-600">
                                Try clearing the filters, or publish a request if you need blood yourself.
                            </p>
                            <a href="{{ route('requests.index') }}" class="btn-secondary btn-sm mt-6">Clear all filters</a>
                        </div>
                    @endforelse
                </div>

                @if ($requests->hasPages())
                    <div class="mt-8">
                        {{ $requests->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.public>

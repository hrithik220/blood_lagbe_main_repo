<x-layouts.public title="Moderate requests">
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-10">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-500 transition hover:text-brand-600">
                <x-icon name="chevron-right" class="h-4 w-4 rotate-180" />
                Back to admin panel
            </a>

            <h1 class="mt-3 font-display text-3xl font-extrabold tracking-tight text-gray-900">Moderate requests</h1>
            <p class="mt-2 text-sm text-gray-600">Review, approve, fulfil or cancel any request on the platform.</p>
        </div>
    </section>

    <section class="container-page py-10">
        <div class="card card-body mb-6">
            <form method="GET" action="{{ route('admin.requests') }}" class="flex flex-wrap items-end gap-3">
                <div class="min-w-[16rem] flex-1">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" name="search" type="search" value="{{ $filters['search'] }}"
                           class="form-input" placeholder="Patient, hospital or area">
                </div>

                <div class="w-48">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-primary">
                    <x-icon name="search" class="h-4 w-4" />
                    Filter
                </button>

                <a href="{{ route('admin.requests') }}" class="btn-secondary">Clear</a>
            </form>
        </div>

        @if ($requests->isEmpty())
            <div class="card card-body py-16 text-center">
                <x-icon name="clipboard-list" class="mx-auto h-10 w-10 text-gray-300" />
                <h2 class="mt-4 text-base font-bold text-gray-900">No requests matched</h2>
                <p class="mt-2 text-sm text-gray-600">Try a different search term or status.</p>
            </div>
        @else
            <div class="card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Request</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Requester</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Urgency</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Responses</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($requests as $request)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <x-blood-group-badge :group="$request->blood_group" />
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-gray-900">
                                                    <a href="{{ route('requests.show', $request) }}" class="hover:text-brand-600">{{ $request->patient_name }}</a>
                                                </p>
                                                <p class="truncate text-xs text-gray-500">{{ $request->hospital }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $request->requester?->name ?? '—' }}</td>

                                    <td class="px-6 py-4">
                                        @if ($request->urgency === 'Critical')
                                            <span class="badge bg-brand-600 text-white">Critical</span>
                                        @elseif ($request->urgency === 'Urgent')
                                            <span class="badge-warning">Urgent</span>
                                        @else
                                            <span class="badge-neutral">Normal</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $request->responses_count }}</td>

                                    <td class="px-6 py-4">
                                        <span class="badge {{ match ($request->status) {
                                            'Fulfilled' => 'badge-success',
                                            'Cancelled', 'Expired' => 'badge-neutral',
                                            default => 'badge-brand',
                                        } }}">
                                            {{ $request->statusLabel() }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap items-center justify-end gap-1.5">
                                            @if ($request->status === 'Pending')
                                                <form method="POST" action="{{ route('requests.approve', $request) }}">
                                                    @csrf
                                                    <button type="submit" class="btn-secondary btn-sm">Approve</button>
                                                </form>
                                            @endif

                                            @if ($request->isOpen())
                                                <form method="POST" action="{{ route('requests.fulfil', $request) }}">
                                                    @csrf
                                                    <button type="submit" class="btn-primary btn-sm">Fulfil</button>
                                                </form>

                                                <form method="POST" action="{{ route('requests.cancel', $request) }}">
                                                    @csrf
                                                    <button type="submit" class="btn-secondary btn-sm">Cancel</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($requests->hasPages())
                <div class="mt-6">{{ $requests->links() }}</div>
            @endif
        @endif
    </section>
</x-layouts.public>

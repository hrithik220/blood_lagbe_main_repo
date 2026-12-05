<x-layouts.public title="Donation history">
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="section-eyebrow">Donor area</span>
                    <h1 class="font-display text-3xl font-extrabold tracking-tight text-gray-900">
                        Donation history
                    </h1>
                    <p class="mt-2 text-sm text-gray-600">
                        Every donation you have made, and when you can donate again.
                    </p>
                </div>

                <a href="{{ route('donor.dashboard') }}" class="btn-secondary btn-sm">Back to dashboard</a>
            </div>
        </div>
    </section>

    <section class="container-page py-10">
        <div class="card card-body mb-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-sm font-bold text-gray-900">Your eligibility</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        Last donation: {{ $donor->last_donation_date?->format('d M Y') ?? 'never recorded' }}
                    </p>
                </div>
                <x-eligibility-badge :donor="$donor" :eligibility="$eligibility" size="lg" />
            </div>
        </div>

        @if ($history->isEmpty())
            <div class="card card-body py-16 text-center">
                <x-icon name="award" class="mx-auto h-10 w-10 text-gray-300" />
                <h2 class="mt-4 text-base font-bold text-gray-900">No donations recorded yet</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm text-gray-600">
                    Once you donate in response to a request and it is marked as fulfilled, it will
                    appear here.
                </p>
                <a href="{{ route('donor.requests') }}" class="btn-primary btn-sm mt-6">Find a request</a>
            </div>
        @else
            <div class="card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Patient</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Hospital</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Units</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($history as $donation)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">
                                        {{ $donation->donated_at->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $donation->bloodRequest?->patient_name ?? '—' }}
                                        @if ($donation->bloodRequest?->blood_group)
                                            <x-blood-group-badge :group="$donation->bloodRequest->blood_group" size="sm" class="ml-1 align-middle" />
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $donation->hospital ?? '—' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $donation->units }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($history->hasPages())
                <div class="mt-6">{{ $history->links() }}</div>
            @endif
        @endif
    </section>
</x-layouts.public>

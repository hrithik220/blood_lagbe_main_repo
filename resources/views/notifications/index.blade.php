<x-layouts.public title="Notifications">
    <section class="border-b border-gray-200 bg-white">
        <div class="container-page py-10">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="section-eyebrow">Inbox</span>
                    <h1 class="font-display text-3xl font-extrabold tracking-tight text-gray-900">
                        Notifications
                    </h1>
                    <p class="mt-2 text-sm text-gray-600">
                        @if ($unreadCount > 0)
                            You have {{ $unreadCount }} unread notification{{ $unreadCount === 1 ? '' : 's' }}.
                        @else
                            You are all caught up.
                        @endif
                    </p>
                </div>

                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.read-all') }}">
                        @csrf
                        <button type="submit" class="btn-secondary btn-sm">
                            <x-icon name="check" class="h-4 w-4" />
                            Mark all as read
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </section>

    <section class="container-page py-10">
        @if ($notifications->isEmpty())
            <div class="card card-body py-16 text-center">
                <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                    <x-icon name="bell" class="h-6 w-6" />
                </span>
                <h2 class="mt-4 text-base font-bold text-gray-900">No notifications yet</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm text-gray-600">
                    You will be notified here when a donor offers to help with one of your requests, or
                    when your offer is accepted.
                </p>
            </div>
        @else
            <div class="card overflow-hidden">
                <ul class="divide-y divide-gray-100">
                    @foreach ($notifications as $notification)
                        @php
                            $data = $notification->data;
                            $isUnread = is_null($notification->read_at);
                        @endphp
                        <li class="{{ $isUnread ? 'bg-brand-50/40' : '' }}">
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                @csrf
                                <button type="submit" class="flex w-full items-start gap-4 px-6 py-4 text-left transition hover:bg-gray-50">
                                    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $isUnread ? 'bg-brand-100 text-brand-600' : 'bg-gray-100 text-gray-500' }}">
                                        <x-icon :name="$data['icon'] ?? 'bell'" class="h-5 w-5" />
                                    </span>

                                    <span class="min-w-0 flex-1">
                                        <span class="flex items-center gap-2">
                                            <span class="truncate text-sm font-bold text-gray-900">{{ $data['title'] ?? 'Notification' }}</span>
                                            @if ($isUnread)
                                                <span class="h-2 w-2 shrink-0 rounded-full bg-brand-600"></span>
                                            @endif
                                        </span>
                                        <span class="mt-1 block text-sm leading-relaxed text-gray-600">{{ $data['message'] ?? '' }}</span>
                                        <span class="mt-1.5 block text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</span>
                                    </span>

                                    <x-icon name="chevron-right" class="mt-2 h-4 w-4 shrink-0 text-gray-400" />
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>

            @if ($notifications->hasPages())
                <div class="mt-6">{{ $notifications->links() }}</div>
            @endif
        @endif
    </section>
</x-layouts.public>

<x-layouts.app title="Notifikasi">
    <div class="mx-auto max-w-3xl space-y-4">
        <div class="flex items-center justify-between rounded-2xl bg-white p-4 shadow-sm">
            <div>
                <h2 class="font-semibold text-slate-800">Kotak masuk</h2>
                <p class="text-sm text-slate-500">{{ $unreadCount }} belum dibaca</p>
            </div>
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    @method('PATCH')
                    <button class="rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-700">Tandai semua dibaca</button>
                </form>
            @endif
        </div>

        <div class="space-y-3">
            @forelse ($notifications as $notification)
                <article class="rounded-2xl border bg-white p-4 shadow-sm {{ $notification->read_at ? 'border-slate-100' : 'border-teal-200' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-medium text-slate-800">{{ $notification->data['title'] ?? 'Notifikasi' }}</h3>
                            <p class="mt-1 text-sm text-slate-600">{{ $notification->data['message'] ?? '' }}</p>
                            <time class="mt-2 block text-xs text-slate-400" datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->format('d/m/Y H:i') }}</time>
                        </div>
                        @unless ($notification->read_at)
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                @csrf
                                @method('PATCH')
                                <button class="whitespace-nowrap text-xs font-medium text-teal-700">Tandai dibaca</button>
                            </form>
                        @endunless
                    </div>
                    @if (isset($notification->data['url']) && str_starts_with($notification->data['url'], '/'))
                        <a href="{{ url($notification->data['url']) }}" class="mt-3 inline-block text-sm font-medium text-teal-700">Buka</a>
                    @endif
                </article>
            @empty
                <p class="rounded-2xl bg-white p-8 text-center text-sm text-slate-500">Belum ada notifikasi.</p>
            @endforelse
        </div>
        {{ $notifications->links() }}
    </div>
</x-layouts.app>

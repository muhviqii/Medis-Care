<x-layouts.app title="Laboratorium">
    <x-page-heading title="Permintaan laboratorium" eyebrow="Layanan diagnostik" description="Tinjau pemeriksaan laboratorium dan status pengerjaannya." />

    <div class="space-y-2">
        @forelse ($orders as $order)
            <a href="{{ route('laboratory.show', $order) }}" class="app-card block">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-slate-800">{{ $order->patient->full_name }}</p>
                        <p class="text-xs text-slate-500">{{ $order->order_code }} &middot; {{ $order->examination_type }}</p>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full
                        {{ match($order->status) { 'completed' => 'bg-teal-50 text-teal-700', 'processing' => 'bg-amber-50 text-amber-700', default => 'bg-slate-100 text-slate-500' } }}">
                        {{ \App\Support\StatusLabel::for($order->status) }}
                    </span>
                </div>
            </a>
        @empty
            <div class="app-empty-state">
                <p class="text-sm font-semibold text-slate-800">Belum ada permintaan pemeriksaan</p>
                <p class="mt-1 text-sm text-slate-500">Permintaan dari rekam medis akan tampil di sini.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
</x-layouts.app>

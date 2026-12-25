<x-layouts.app title="Invoice">
    <x-page-heading title="Daftar tagihan" eyebrow="Keuangan" description="Pantau status pembayaran dan rincian tagihan pasien." />

    <div class="app-filter-panel">
        <form method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <label for="invoice-status" class="text-sm font-medium text-slate-700">Status pembayaran</label>
        <select id="invoice-status" name="status" class="w-full sm:w-auto">
            <option value="">Semua Status</option>
            @foreach (['pending' => 'Pending', 'unpaid' => 'Belum Dibayar', 'partial' => 'Dibayar Sebagian', 'paid' => 'Lunas', 'cancelled' => 'Dibatalkan'] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="app-button-secondary">Terapkan filter</button>
        </form>
    </div>

    <div class="space-y-2">
        @forelse ($invoices as $invoice)
            <a href="{{ route('invoices.show', $invoice) }}" class="app-card block">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-slate-800">{{ $invoice->patient->full_name }}</p>
                        <p class="text-xs text-slate-500">{{ $invoice->invoice_number }} &middot; {{ ucfirst($invoice->service_type) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-slate-800">Rp{{ number_format($invoice->grand_total, 0, ',', '.') }}</p>
                        <span class="text-xs px-2 py-0.5 rounded-full
                            {{ match($invoice->status) { 'paid' => 'bg-teal-50 text-teal-700', 'partial' => 'bg-amber-50 text-amber-700', 'unpaid' => 'bg-red-50 text-red-700', default => 'bg-slate-100 text-slate-500' } }}">
                            {{ \App\Support\StatusLabel::for($invoice->status) }}
                        </span>
                    </div>
                </div>
            </a>
        @empty
            <div class="app-empty-state">
                <p class="text-sm font-semibold text-slate-800">Belum ada tagihan</p>
                <p class="mt-1 text-sm text-slate-500">Tagihan akan muncul setelah layanan pasien dibuat.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $invoices->links() }}</div>
</x-layouts.app>

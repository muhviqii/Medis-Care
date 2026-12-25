<x-layouts.app title="Laporan">
    <div class="mx-auto max-w-6xl space-y-4">
        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-end gap-3 rounded-2xl bg-white p-4 shadow-sm">
            <label class="text-sm text-slate-600">
                Dari tanggal
                <input type="date" name="start_date" value="{{ $startDate }}" class="mt-1 block rounded-lg border-slate-300 text-sm">
            </label>
            <label class="text-sm text-slate-600">
                Sampai tanggal
                <input type="date" name="end_date" value="{{ $endDate }}" class="mt-1 block rounded-lg border-slate-300 text-sm">
            </label>
            <button class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-medium text-white">Tampilkan</button>
            <a href="{{ route('reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Unduh CSV</a>
            @if ($canViewDetailed)
                <a href="{{ route('reports.detailed', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Laporan rinci</a>
            @endif
        </form>

        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
            <div class="metric-card rounded-2xl bg-white p-4"><p class="text-xs font-medium text-slate-500">Total pasien</p><p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['totals']['patients'], 0, ',', '.') }}</p></div>
            <div class="metric-card rounded-2xl bg-white p-4"><p class="text-xs font-medium text-slate-500">Pasien baru</p><p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['totals']['new_patients'], 0, ',', '.') }}</p></div>
            <div class="metric-card rounded-2xl bg-white p-4"><p class="text-xs font-medium text-slate-500">Kunjungan</p><p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['totals']['appointments'], 0, ',', '.') }}</p></div>
            <div class="metric-card rounded-2xl bg-white p-4"><p class="text-xs font-medium text-slate-500">Rawat inap</p><p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['totals']['admissions'], 0, ',', '.') }}</p></div>
            <div class="metric-card rounded-2xl bg-white p-4"><p class="text-xs font-medium text-slate-500">Pembayaran berhasil</p><p class="mt-2 text-lg font-semibold tracking-tight text-slate-900">Rp {{ number_format($summary['totals']['revenue'], 0, ',', '.') }}</p></div>
            <div class="metric-card rounded-2xl bg-white p-4"><p class="text-xs font-medium text-slate-500">Tagihan belum lunas</p><p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['totals']['unpaid_invoices'], 0, ',', '.') }}</p></div>
            <div class="metric-card rounded-2xl bg-white p-4"><p class="text-xs font-medium text-slate-500">Dokter aktif</p><p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['totals']['active_doctors'], 0, ',', '.') }}</p></div>
            <div class="metric-card rounded-2xl bg-white p-4"><p class="text-xs font-medium text-slate-500">Bed tersedia</p><p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($summary['totals']['available_beds'], 0, ',', '.') }}</p></div>
        </div>

        @php
            $hasActivityData = array_sum($summary['chart']['appointments']) > 0
                || collect($summary['chart']['payments'])->sum() > 0;
        @endphp
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="mb-4">
                <h2 class="font-semibold text-slate-900">Kunjungan dan pembayaran per hari</h2>
                <p class="mt-1 text-xs text-slate-500">{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
            </div>
            @if ($hasActivityData)
                <div class="h-72 sm:h-80">
                    <canvas aria-label="Grafik kunjungan dan pembayaran"
                            data-dashboard-chart="{{ json_encode($summary['chart'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"></canvas>
                </div>
            @else
                <x-empty-chart />
            @endif
        </section>
    </div>
</x-layouts.app>

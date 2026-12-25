@php
    $hasActivityData = array_sum($metrics['chart']['appointments']) > 0
        || collect($metrics['chart']['payments'])->sum() > 0;
@endphp

<div class="mb-5 flex flex-wrap items-end justify-between gap-3">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-teal-700">Ikhtisar operasional</p>
        <p class="mt-1 text-sm text-slate-500">Ringkasan aktivitas rumah sakit untuk tujuh hari terakhir.</p>
    </div>
    <span class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600">7 hari terakhir</span>
</div>

<div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-4">
    <div class="metric-card rounded-2xl bg-white p-4 sm:p-5">
        <p class="text-xs font-medium text-slate-500">Total pasien</p>
        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($metrics['totals']['patients'], 0, ',', '.') }}</p>
    </div>
    <div class="metric-card rounded-2xl bg-white p-4 sm:p-5">
        <p class="text-xs font-medium text-slate-500">Pasien baru</p>
        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($metrics['totals']['new_patients'], 0, ',', '.') }}</p>
    </div>
    @if ($canViewFinancialMetrics)
        <div class="metric-card rounded-2xl bg-white p-4 sm:p-5">
            <p class="text-xs font-medium text-slate-500">Pendapatan</p>
            <p class="mt-2 text-lg font-semibold tracking-tight text-slate-900">Rp {{ number_format($metrics['totals']['revenue'], 0, ',', '.') }}</p>
        </div>
    @endif
    <div class="metric-card rounded-2xl bg-white p-4 sm:p-5">
        <p class="text-xs font-medium text-slate-500">Kunjungan</p>
        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($metrics['totals']['appointments'], 0, ',', '.') }}</p>
    </div>
    <div class="metric-card rounded-2xl bg-white p-4 sm:p-5">
        <p class="text-xs font-medium text-slate-500">Rawat inap</p>
        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($metrics['totals']['admissions'], 0, ',', '.') }}</p>
    </div>
    @if ($canViewFinancialMetrics)
        <div class="metric-card rounded-2xl bg-white p-4 sm:p-5">
            <p class="text-xs font-medium text-slate-500">Tagihan belum lunas</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($metrics['totals']['unpaid_invoices'], 0, ',', '.') }}</p>
        </div>
    @endif
    <div class="metric-card rounded-2xl bg-white p-4 sm:p-5">
        <p class="text-xs font-medium text-slate-500">Dokter aktif</p>
        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($metrics['totals']['active_doctors'], 0, ',', '.') }}</p>
    </div>
    <div class="metric-card rounded-2xl bg-white p-4 sm:p-5">
        <p class="text-xs font-medium text-slate-500">Bed tersedia</p>
        <p class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($metrics['totals']['available_beds'], 0, ',', '.') }}</p>
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-3">
    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6 xl:col-span-2">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-semibold text-slate-900">Aktivitas layanan</h2>
                <p class="mt-1 text-xs text-slate-500">{{ $startDate->format('d/m/Y') }} – {{ $endDate->format('d/m/Y') }}</p>
            </div>
            @can('reports.view-aggregate')
                <a href="{{ route('reports.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold text-teal-700 transition hover:bg-teal-50">Buka laporan <span aria-hidden="true">&rarr;</span></a>
            @endcan
        </div>
        @if ($hasActivityData)
            <div class="h-64 sm:h-72">
                <canvas aria-label="Grafik kunjungan dan pembayaran 7 hari terakhir"
                        data-dashboard-chart="{{ json_encode($metrics['chart'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"></canvas>
            </div>
        @else
            <x-empty-chart />
        @endif
    </section>

    <aside class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-4">
            <h2 class="font-semibold text-slate-900">Akses cepat</h2>
            <p class="mt-1 text-xs text-slate-500">Buka area kerja yang sering digunakan.</p>
        </div>
        <div class="space-y-2">
            @can('patients.view')
                <a href="{{ route('patients.index') }}" class="quick-action-link">
                    <span><span class="block text-sm font-semibold text-slate-800">Data pasien</span><span class="mt-0.5 block text-xs text-slate-500">Lihat dan kelola data pasien</span></span>
                    <span aria-hidden="true" class="text-lg text-slate-400">&rarr;</span>
                </a>
            @endcan
            <a href="{{ route('schedules.index') }}" class="quick-action-link">
                <span><span class="block text-sm font-semibold text-slate-800">Jadwal dokter</span><span class="mt-0.5 block text-xs text-slate-500">Periksa jadwal praktik</span></span>
                <span aria-hidden="true" class="text-lg text-slate-400">&rarr;</span>
            </a>
            @can('registrations.manage')
                <a href="{{ route('registration.index') }}" class="quick-action-link">
                    <span><span class="block text-sm font-semibold text-slate-800">Pendaftaran</span><span class="mt-0.5 block text-xs text-slate-500">Kelola kunjungan pasien</span></span>
                    <span aria-hidden="true" class="text-lg text-slate-400">&rarr;</span>
                </a>
            @endcan
            @can('queues.manage')
                <a href="{{ route('queue.index') }}" class="quick-action-link">
                    <span><span class="block text-sm font-semibold text-slate-800">Antrean pasien</span><span class="mt-0.5 block text-xs text-slate-500">Pantau antrean hari ini</span></span>
                    <span aria-hidden="true" class="text-lg text-slate-400">&rarr;</span>
                </a>
            @endcan
        </div>
    </aside>
</div>

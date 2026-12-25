<x-layouts.app title="Pendaftaran">
    <x-page-heading title="Pendaftaran kunjungan" eyebrow="Layanan pasien" description="Lihat kunjungan terdaftar dan kelola antrean pasien.">
        <a href="{{ route('registration.create') }}" class="app-button-primary">Daftar pasien</a>
    </x-page-heading>

    <div class="app-filter-panel">
        <form method="GET" class="flex flex-col gap-3 sm:flex-row">
            <input type="date" name="date" value="{{ request('date', now()->toDateString()) }}"
                   aria-label="Tanggal pendaftaran" class="rounded-xl border-slate-300 text-sm py-2.5 px-4">
            <select name="status" aria-label="Status pendaftaran" class="rounded-xl border-slate-300 text-sm py-2.5 px-4">
                <option value="">Semua Status</option>
                @foreach (['registered' => 'Terdaftar', 'waiting' => 'Menunggu', 'called' => 'Dipanggil', 'in_service' => 'Dilayani', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="app-button-secondary">Terapkan filter</button>
        </form>
    </div>

    <div class="space-y-2">
        @forelse ($appointments as $appointment)
            <a href="{{ route('registration.show', $appointment) }}" class="app-card block">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-slate-800">{{ $appointment->patient->full_name }}</p>
                        <p class="text-xs text-slate-500">{{ $appointment->doctor->name }} &middot; {{ $appointment->polyclinic->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-teal-700">{{ $appointment->queue->queue_number ?? '-' }}</p>
                        <p class="text-xs text-slate-500">{{ \App\Support\StatusLabel::for($appointment->status) }}</p>
                    </div>
                </div>
            </a>
        @empty
            <div class="app-empty-state">
                <p class="text-sm font-semibold text-slate-800">Belum ada pendaftaran</p>
                <p class="mt-1 text-sm text-slate-500">Belum ada kunjungan yang cocok dengan tanggal dan status yang dipilih.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $appointments->links() }}</div>
</x-layouts.app>

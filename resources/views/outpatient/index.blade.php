<x-layouts.app title="Rawat Jalan">
    <x-page-heading title="Kunjungan rawat jalan" eyebrow="Layanan pasien" description="Tinjau kunjungan harian dan status pelayanan pasien." />

    <div class="app-filter-panel">
        <form method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <label for="outpatient-date" class="text-sm font-medium text-slate-700">Tanggal kunjungan</label>
            <input id="outpatient-date" type="date" name="date" value="{{ request('date', now()->toDateString()) }}">
            <button class="app-button-secondary">Terapkan filter</button>
        </form>
    </div>

    <div class="space-y-2">
        @forelse ($appointments as $appointment)
            <a href="{{ route('outpatient.show', $appointment) }}" class="app-card block">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-slate-800">{{ $appointment->patient->full_name }}</p>
                        <p class="text-xs text-slate-500">{{ $appointment->doctor->name }} &middot; {{ $appointment->polyclinic->name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-teal-700">{{ $appointment->queue->queue_number ?? '-' }}</p>
                        <span class="text-xs px-2 py-0.5 rounded-full
                            {{ match($appointment->status) { 'in_service' => 'bg-amber-50 text-amber-700', 'completed' => 'bg-teal-50 text-teal-700', default => 'bg-slate-100 text-slate-500' } }}">
                            {{ \App\Support\StatusLabel::for($appointment->status) }}
                        </span>
                    </div>
                </div>
            </a>
        @empty
            <div class="app-empty-state">
                <p class="text-sm font-semibold text-slate-800">Tidak ada kunjungan</p>
                <p class="mt-1 text-sm text-slate-500">Tidak ada kunjungan rawat jalan pada tanggal yang dipilih.</p>
            </div>
        @endforelse
    </div>
</x-layouts.app>

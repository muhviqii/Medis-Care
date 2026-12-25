<x-layouts.app title="Data Dokter">
    <x-page-heading
        title="Direktori dokter"
        eyebrow="Tenaga medis"
        description="Kelola profil, spesialisasi, dan status praktik dokter."
    >
        @can('create', \App\Models\Doctor::class)
            <a href="{{ route('doctors.create') }}" class="app-button-primary">Tambah dokter</a>
        @endcan
    </x-page-heading>

    <section class="app-filter-panel" aria-label="Pencarian dan filter dokter">
        <form method="GET" role="search" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_14rem_12rem_auto] lg:items-end">
            <div>
                <label for="doctor-search" class="mb-1.5 block text-sm font-medium text-slate-700">Cari dokter</label>
                <input id="doctor-search" type="search" name="search" value="{{ request('search') }}"
                       placeholder="Nama dokter" class="w-full text-sm">
            </div>
            <div>
                <label for="doctor-specialty" class="mb-1.5 block text-sm font-medium text-slate-700">Spesialisasi</label>
                <select id="doctor-specialty" name="specialty_id" class="w-full text-sm">
                    <option value="">Semua spesialisasi</option>
                    @foreach ($specialties as $specialty)
                        <option value="{{ $specialty->id }}" @selected((string) request('specialty_id') === (string) $specialty->id)>{{ $specialty->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="doctor-status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
                <select id="doctor-status" name="status" class="w-full text-sm">
                    <option value="">Semua status</option>
                    <option value="active" @selected(request('status') === 'active')>Aktif</option>
                    <option value="on_leave" @selected(request('status') === 'on_leave')>Cuti</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="app-button-secondary">Terapkan</button>
                @if (request()->filled('search') || request()->filled('specialty_id') || request()->filled('status'))
                    <a href="{{ route('doctors.index') }}" class="app-button-secondary">Reset</a>
                @endif
            </div>
        </form>
        <p class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-500">
            @if ($doctors->total() > 0)
                Menampilkan {{ $doctors->firstItem() }}–{{ $doctors->lastItem() }} dari {{ $doctors->total() }} dokter
            @else
                Tidak ada dokter yang cocok dengan filter ini.
            @endif
        </p>
    </section>

    @if ($doctors->count())
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($doctors as $doctor)
                <a href="{{ route('doctors.show', $doctor) }}" class="app-card group block hover:border-teal-200 hover:shadow-md">
                    <div class="flex items-start gap-3">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-teal-50 text-base font-bold text-teal-800 ring-1 ring-inset ring-teal-100">
                            {{ strtoupper(substr($doctor->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold text-slate-900 group-hover:text-teal-800">{{ $doctor->name }}</p>
                            <p class="mt-1 truncate text-sm text-slate-600">{{ $doctor->specialty?->name ?: 'Spesialisasi belum diatur' }}</p>
                            <p class="mt-0.5 truncate text-xs text-slate-500">{{ $doctor->polyclinic?->name ?: 'Poli belum diatur' }}</p>
                        </div>
                        <span class="app-badge shrink-0
                            {{ match($doctor->status) { 'active' => 'app-badge--success', 'on_leave' => 'app-badge--warning', default => 'app-badge--muted' } }}">
                            {{ match($doctor->status) { 'active' => 'Aktif', 'on_leave' => 'Cuti', default => 'Nonaktif' } }}
                        </span>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-500">
                        <span>{{ $doctor->doctor_code }}</span>
                        <span class="font-semibold text-teal-800">Lihat profil <span aria-hidden="true">→</span></span>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="app-empty-state">
            <p class="font-semibold text-slate-800">{{ request('search') || request('specialty_id') || request('status') ? 'Dokter tidak ditemukan' : 'Belum ada data dokter' }}</p>
            <p class="mt-1 text-sm text-slate-500">Ubah filter pencarian atau tambahkan profil dokter baru.</p>
        </div>
    @endif

    @if ($doctors->hasPages())
        <div class="mt-5">{{ $doctors->links() }}</div>
    @endif
</x-layouts.app>

<x-layouts.app title="Data Pasien">
    <x-page-heading
        title="Direktori pasien"
        eyebrow="Manajemen pasien"
        description="Cari, tinjau, dan kelola informasi pasien dengan aman."
    >
        @can('create', \App\Models\Patient::class)
            <a href="{{ route('patients.create') }}" class="app-button-primary">Tambah pasien</a>
        @endcan
    </x-page-heading>

    <section class="app-filter-panel" aria-label="Pencarian dan filter pasien">
        <form method="GET" role="search" class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_12rem_auto] sm:items-end">
            <div>
                <label for="patient-search" class="mb-1.5 block text-sm font-medium text-slate-700">Cari pasien</label>
                <input id="patient-search" type="search" name="search" value="{{ request('search') }}"
                       placeholder="Nama, NIK, atau nomor rekam medis" class="w-full text-sm">
            </div>
            <div>
                <label for="patient-status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
                <select id="patient-status" name="status" class="w-full text-sm">
                    <option value="">Semua status</option>
                    <option value="active" @selected(request('status') === 'active')>Aktif</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="app-button-secondary">Terapkan</button>
                @if (request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('patients.index') }}" class="app-button-secondary">Reset</a>
                @endif
            </div>
        </form>
        <p class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-500">
            @if ($patients->total() > 0)
                Menampilkan {{ $patients->firstItem() }}–{{ $patients->lastItem() }} dari {{ $patients->total() }} pasien
            @else
                Tidak ada pasien yang cocok dengan filter ini.
            @endif
        </p>
    </section>

    <div class="space-y-3 md:hidden">
        @forelse ($patients as $patient)
            <a href="{{ route('patients.show', $patient) }}" class="app-card block hover:border-teal-200 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-slate-900">{{ $patient->full_name }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $patient->medical_record_number }}</p>
                    </div>
                    <span class="app-badge {{ $patient->status === 'active' ? 'app-badge--success' : 'app-badge--muted' }}">
                        {{ $patient->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 border-t border-slate-100 pt-3 text-xs text-slate-500">
                    <span>NIK {{ $patient->nik }}</span>
                    <span>{{ $patient->phone ?: 'Telepon belum diisi' }}</span>
                </div>
            </a>
        @empty
            <div class="app-empty-state">
                <p class="font-semibold text-slate-800">{{ request('search') || request('status') ? 'Pasien tidak ditemukan' : 'Belum ada data pasien' }}</p>
                <p class="mt-1 text-sm text-slate-500">Ubah filter pencarian atau tambahkan data pasien baru.</p>
            </div>
        @endforelse
    </div>

    <div class="app-table-shell hidden md:block">
        <table class="app-table w-full min-w-[760px]">
            <thead>
                <tr>
                    <th scope="col">No. RM</th>
                    <th scope="col">Nama pasien</th>
                    <th scope="col">NIK</th>
                    <th scope="col">Telepon</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($patients as $patient)
                    <tr>
                        <td class="whitespace-nowrap font-medium text-slate-600">{{ $patient->medical_record_number }}</td>
                        <td class="font-semibold text-slate-900">{{ $patient->full_name }}</td>
                        <td class="whitespace-nowrap text-slate-600">{{ $patient->nik }}</td>
                        <td class="whitespace-nowrap text-slate-600">{{ $patient->phone ?: '—' }}</td>
                        <td>
                            <span class="app-badge {{ $patient->status === 'active' ? 'app-badge--success' : 'app-badge--muted' }}">
                                {{ $patient->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <div class="flex justify-end gap-1">
                                <a href="{{ route('patients.show', $patient) }}" class="app-text-link">Detail</a>
                                @can('update', $patient)
                                    <a href="{{ route('patients.edit', $patient) }}" class="app-text-link">Edit</a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-sm text-slate-500">Tidak ada pasien yang cocok dengan filter ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($patients->hasPages())
        <div class="mt-5">{{ $patients->links() }}</div>
    @endif
</x-layouts.app>

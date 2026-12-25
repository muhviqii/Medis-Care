<x-layouts.app title="Data Obat">
    <x-page-heading
        title="Katalog obat"
        eyebrow="Farmasi"
        description="Kelola informasi obat, harga, status, dan ketersediaan stok."
    >
        <a href="{{ route('medications.create') }}" class="app-button-primary">Tambah obat</a>
    </x-page-heading>

    <section class="app-filter-panel" aria-label="Pencarian dan filter obat">
        <form method="GET" role="search" class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_14rem_auto] sm:items-end">
            <div>
                <label for="medication-search" class="mb-1.5 block text-sm font-medium text-slate-700">Cari obat</label>
                <input id="medication-search" type="search" name="search" value="{{ request('search') }}"
                       placeholder="Nama obat" class="w-full text-sm">
            </div>
            <div>
                <label for="medication-category" class="mb-1.5 block text-sm font-medium text-slate-700">Kategori</label>
                <input id="medication-category" type="text" name="category" value="{{ request('category') }}"
                       placeholder="Semua kategori" class="w-full text-sm">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="app-button-secondary">Terapkan</button>
                @if (request()->filled('search') || request()->filled('category'))
                    <a href="{{ route('medications.index') }}" class="app-button-secondary">Reset</a>
                @endif
            </div>
        </form>
        <p class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-500">
            @if ($medications->total() > 0)
                Menampilkan {{ $medications->firstItem() }}–{{ $medications->lastItem() }} dari {{ $medications->total() }} obat
            @else
                Tidak ada obat yang cocok dengan filter ini.
            @endif
        </p>
    </section>

    <div class="app-table-shell">
        <table class="app-table w-full min-w-[760px]">
            <thead>
                <tr>
                    <th scope="col">Kode</th>
                    <th scope="col">Nama obat</th>
                    <th scope="col">Satuan</th>
                    <th scope="col" class="text-right">Harga</th>
                    <th scope="col" class="text-right">Stok</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($medications as $medication)
                    <tr>
                        <td class="whitespace-nowrap font-medium text-slate-600">{{ $medication->code }}</td>
                        <td>
                            <p class="font-semibold text-slate-900">{{ $medication->name }}</p>
                            @if ($medication->category)
                                <p class="mt-0.5 text-xs text-slate-500">{{ $medication->category }}</p>
                            @endif
                        </td>
                        <td class="text-slate-600">{{ $medication->unit }}</td>
                        <td class="whitespace-nowrap text-right font-medium text-slate-700">Rp {{ number_format($medication->price, 0, ',', '.') }}</td>
                        <td class="whitespace-nowrap text-right">
                            <span class="font-semibold {{ $medication->stock < 10 ? 'text-amber-800' : 'text-slate-700' }}">{{ number_format($medication->stock) }}</span>
                            @if ($medication->stock < 10)
                                <span class="ml-1 app-badge app-badge--warning">Stok rendah</span>
                            @endif
                        </td>
                        <td>
                            <span class="app-badge {{ $medication->is_active ? 'app-badge--success' : 'app-badge--muted' }}">
                                {{ $medication->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-right">
                            <a href="{{ route('medications.edit', $medication) }}" class="app-text-link">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center">
                            <p class="font-semibold text-slate-800">{{ request('search') || request('category') ? 'Obat tidak ditemukan' : 'Belum ada data obat' }}</p>
                            <p class="mt-1 text-sm text-slate-500">Ubah filter pencarian atau tambahkan obat baru.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($medications->hasPages())
        <div class="mt-5">{{ $medications->links() }}</div>
    @endif
</x-layouts.app>

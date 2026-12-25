<x-layouts.app title="Kamar & Bed">
    <x-page-heading title="Kamar dan tempat tidur" eyebrow="Fasilitas rawat inap" description="Pantau kapasitas ruangan dan perbarui status tempat tidur.">
        @if (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('admin_rs'))
            <a href="{{ route('rooms.create') }}" class="app-button-primary">Tambah ruangan</a>
        @endif
    </x-page-heading>

    <div class="mb-6 grid grid-cols-2 gap-3 md:grid-cols-4">
        <div class="metric-card flex items-center justify-between rounded-2xl bg-white p-4">
            <div><p class="text-2xl font-semibold text-slate-900">{{ $summary['available'] ?? 0 }}</p><p class="text-xs text-slate-500">Tersedia</p></div>
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-teal-50"><span class="h-2.5 w-2.5 rounded-full bg-teal-600"></span></span>
        </div>
        <div class="metric-card flex items-center justify-between rounded-2xl bg-white p-4">
            <div><p class="text-2xl font-semibold text-slate-900">{{ $summary['occupied'] ?? 0 }}</p><p class="text-xs text-slate-500">Terisi</p></div>
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-rose-50"><span class="h-2.5 w-2.5 rounded-full bg-rose-600"></span></span>
        </div>
        <div class="metric-card flex items-center justify-between rounded-2xl bg-white p-4">
            <div><p class="text-2xl font-semibold text-slate-900">{{ $summary['cleaning'] ?? 0 }}</p><p class="text-xs text-slate-500">Dibersihkan</p></div>
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-amber-50"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span></span>
        </div>
        <div class="metric-card flex items-center justify-between rounded-2xl bg-white p-4">
            <div><p class="text-2xl font-semibold text-slate-900">{{ $summary['maintenance'] ?? 0 }}</p><p class="text-xs text-slate-500">Perlu perbaikan</p></div>
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100"><span class="h-2.5 w-2.5 rounded-full bg-slate-500"></span></span>
        </div>
    </div>

    <div class="space-y-3">
        @forelse ($rooms as $room)
            <section class="app-card" aria-label="Ruangan {{ $room->room_number }}">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="font-semibold text-slate-900">{{ $room->building }} — Lt. {{ $room->floor }} — {{ $room->room_number }}</h3>
                        <p class="mt-1 text-xs text-slate-500">Kelas {{ strtoupper(str_replace('_', ' ', $room->room_class)) }}</p>
                    </div>
                    <span class="app-badge app-badge--muted">{{ $room->beds->count() }} bed</span>
                </div>

                <div class="flex flex-wrap gap-2">
                    @forelse ($room->beds as $bed)
                        @php($bedStatusLabel = ['available' => 'Tersedia', 'occupied' => 'Terisi', 'cleaning' => 'Dibersihkan', 'maintenance' => 'Maintenance'][$bed->status] ?? $bed->status)
                        @if ($bed->status === 'occupied' || ! auth()->user()->hasRole('super_admin', 'admin_rs', 'perawat'))
                            <span class="app-badge {{ match($bed->status) { 'available' => 'app-badge--success', 'occupied' => 'app-badge--danger', 'cleaning' => 'app-badge--warning', default => 'app-badge--muted' } }}">
                                Bed {{ $bed->bed_number }} — {{ $bedStatusLabel }}
                            </span>
                        @else
                            @php($allowedBedStatuses = match($bed->status) {
                                'available' => ['available' => 'Tersedia', 'maintenance' => 'Maintenance'],
                                'cleaning' => ['cleaning' => 'Dibersihkan', 'available' => 'Tersedia', 'maintenance' => 'Maintenance'],
                                'maintenance' => ['maintenance' => 'Maintenance', 'available' => 'Tersedia', 'cleaning' => 'Dibersihkan'],
                                default => [],
                            })
                            <form method="POST" action="{{ route('beds.update-status', $bed) }}" class="inline">
                                @csrf
                                <label class="sr-only" for="bed-status-{{ $bed->id }}">Status Bed {{ $bed->bed_number }} di Ruang {{ $room->room_number }}</label>
                                <select id="bed-status-{{ $bed->id }}" name="status" onchange="if (confirm('Ubah status tempat tidur ini?')) this.form.submit(); else this.form.reset();"
                                        class="text-xs rounded-lg px-2 py-1 border">
                                    @foreach ($allowedBedStatuses as $value => $label)
                                        <option value="{{ $value }}" @selected($bed->status === $value)>Bed {{ $bed->bed_number }} — {{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        @endif
                    @empty
                        <p class="text-sm text-slate-500">Belum ada tempat tidur di ruangan ini.</p>
                    @endforelse
                </div>
            </section>
        @empty
            <div class="app-empty-state">
                <p class="text-sm font-semibold text-slate-800">Belum ada ruangan</p>
                <p class="mt-1 text-sm text-slate-500">Ruangan dan tempat tidur akan ditampilkan di sini setelah ditambahkan.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $rooms->links() }}</div>
</x-layouts.app>

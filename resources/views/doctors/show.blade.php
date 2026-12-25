<x-layouts.app :title="$doctor->name">
    <x-page-heading
        title="Profil dokter"
        :eyebrow="'Profil dokter · '.$doctor->doctor_code"
        :description="($doctor->specialty?->name ?: 'Spesialisasi belum diatur').' · '.($doctor->polyclinic?->name ?: 'Poli belum diatur')"
    >
        @can('update', $doctor)
            <a href="{{ route('doctors.edit', $doctor) }}" class="app-button-primary">Edit profil</a>
        @endcan
        @can('delete', $doctor)
            <form method="POST" action="{{ route('doctors.destroy', $doctor) }}"
                  onsubmit="return confirm('Nonaktifkan profil dokter ini? Riwayat praktik akan tetap disimpan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="app-button-danger">Nonaktifkan</button>
            </form>
        @endcan
        <a href="{{ route('doctors.index') }}" class="app-button-secondary">Kembali</a>
    </x-page-heading>

    <div class="grid gap-4 lg:grid-cols-2">
        <section class="app-card">
            <h3 class="mb-4 text-base font-semibold text-slate-900">Informasi profesional</h3>
            <dl class="grid grid-cols-1 gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">NIP</dt><dd class="mt-1 font-medium text-slate-800">{{ $doctor->nip ?: 'Belum diisi' }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Status</dt><dd class="mt-1"><span class="app-badge {{ match($doctor->status) { 'active' => 'app-badge--success', 'on_leave' => 'app-badge--warning', default => 'app-badge--muted' } }}">{{ \App\Support\StatusLabel::for($doctor->status) }}</span></dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Nomor STR</dt><dd class="mt-1 font-medium text-slate-800">{{ $doctor->str_number ?: 'Belum diisi' }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Nomor SIP</dt><dd class="mt-1 font-medium text-slate-800">{{ $doctor->sip_number ?: 'Belum diisi' }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Email</dt><dd class="mt-1 font-medium text-slate-800">{{ $doctor->email ?: 'Belum diisi' }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Telepon</dt><dd class="mt-1 font-medium text-slate-800">{{ $doctor->phone ?: 'Belum diisi' }}</dd></div>
            </dl>
        </section>
        <section class="app-card">
            <h3 class="mb-4 text-base font-semibold text-slate-900">Jadwal mendatang</h3>
            @forelse ($doctor->schedules as $schedule)
                <div class="flex items-center justify-between gap-4 border-t border-slate-100 py-3 text-sm">
                    <span class="font-medium text-slate-700">{{ \Illuminate\Support\Carbon::parse($schedule->schedule_date)->translatedFormat('d M Y') }} <span class="font-normal text-slate-500">· {{ $schedule->start_time }}–{{ $schedule->end_time }}</span></span>
                    <span class="shrink-0 text-xs text-slate-500">{{ \App\Support\StatusLabel::for($schedule->status) }}</span>
                </div>
            @empty
                <p class="rounded-xl bg-slate-50 px-4 py-5 text-sm text-slate-500">Belum ada jadwal praktik mendatang.</p>
            @endforelse
        </section>
    </div>
</x-layouts.app>

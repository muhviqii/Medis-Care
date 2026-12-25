<x-layouts.app title="Rawat Inap">
    <x-page-heading title="Perawatan rawat inap" eyebrow="Perawatan pasien" description="Pantau pasien yang sedang dirawat dan riwayat pasien yang telah pulang.">
        <a href="{{ route('inpatient.create') }}" class="app-button-primary">Rawat inap baru</a>
    </x-page-heading>

    <div class="app-filter-panel">
        <label for="admission-status" class="mb-1.5 block text-sm font-medium text-slate-700">Status perawatan</label>
        <select id="admission-status" onchange="location.href=this.value" class="w-full sm:w-auto">
            <option value="{{ route('inpatient.index') }}" @selected(request('status') !== 'discharged')>Sedang dirawat</option>
            <option value="{{ route('inpatient.index', ['status' => 'discharged']) }}" @selected(request('status') === 'discharged')>Sudah pulang</option>
        </select>
    </div>

    <div class="space-y-2">
        @forelse ($admissions as $admission)
            <a href="{{ route('inpatient.show', $admission) }}" class="app-card block">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-slate-800">{{ $admission->patient->full_name }}</p>
                        <p class="text-xs text-slate-500">{{ $admission->admission_code }} &middot; {{ $admission->bed->room->room_number }} / Bed {{ $admission->bed->bed_number }}</p>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $admission->status === 'discharged' ? 'bg-slate-100 text-slate-500' : 'bg-teal-50 text-teal-700' }}">
                        {{ \App\Support\StatusLabel::for($admission->status) }}
                    </span>
                </div>
            </a>
        @empty
            <div class="app-empty-state">
                <p class="text-sm font-semibold text-slate-800">Tidak ada data perawatan</p>
                <p class="mt-1 text-sm text-slate-500">Belum ada pasien dengan status ini.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $admissions->links() }}</div>
</x-layouts.app>

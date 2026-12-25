<x-layouts.app title="Jadwal Dokter">
    <x-page-heading title="Jadwal dokter" eyebrow="Penjadwalan" description="Pantau ketersediaan dokter dan atur jadwal praktik.">
        @can('schedules.manage')
            <a href="{{ route('schedules.create') }}" class="app-button-primary">Tambah jadwal</a>
        @endcan
    </x-page-heading>

    <div class="app-filter-panel space-y-4">
        <nav class="flex flex-wrap gap-2" aria-label="Tampilan jadwal">
            @foreach (['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan'] as $key => $label)
                <a href="{{ route('schedules.index', ['view' => $key, 'date' => $anchor->toDateString(), 'doctor_id' => request('doctor_id')]) }}"
                   @if ($view === $key) aria-current="page" @endif
                   class="rounded-xl px-3 py-2 text-sm font-medium transition {{ $view === $key ? 'bg-teal-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('schedules.index') }}" class="grid gap-3 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
            <input type="hidden" name="view" value="{{ $view }}">
            <div>
                <label for="schedule-date" class="mb-1.5 block text-sm font-medium text-slate-700">Tanggal acuan</label>
                <input id="schedule-date" type="date" name="date" value="{{ $anchor->toDateString() }}" class="w-full">
            </div>
            <div>
                <label for="schedule-doctor" class="mb-1.5 block text-sm font-medium text-slate-700">Dokter</label>
                <select id="schedule-doctor" name="doctor_id" class="w-full">
                    <option value="">Semua dokter</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}" @selected((string) request('doctor_id') === (string) $doctor->id)>{{ $doctor->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="app-button-secondary">Terapkan</button>
        </form>
    </div>

    <div class="mb-4 flex items-center justify-between gap-3">
        <a href="{{ route('schedules.index', ['view' => $view, 'date' => $previousDate, 'doctor_id' => request('doctor_id')]) }}"
           class="app-button-secondary" aria-label="Periode sebelumnya">&larr; Sebelumnya</a>
        <p class="text-center text-sm font-semibold text-slate-700">
            @if ($view === 'monthly')
                {{ $anchor->translatedFormat('F Y') }}
            @else
                {{ $start->translatedFormat('d M Y') }} &ndash; {{ $end->translatedFormat('d M Y') }}
            @endif
        </p>
        <a href="{{ route('schedules.index', ['view' => $view, 'date' => $nextDate, 'doctor_id' => request('doctor_id')]) }}"
           class="app-button-secondary" aria-label="Periode berikutnya">Berikutnya &rarr;</a>
    </div>

    @if ($view === 'monthly')
        @if ($schedules->isEmpty())
            <div class="mb-4 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-500">
                Tidak ada jadwal praktik pada bulan ini untuk filter yang dipilih.
            </div>
        @endif

        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="min-w-[700px]">
                <div class="grid grid-cols-7 border-b border-slate-200 bg-slate-50 text-center text-xs font-semibold text-slate-500">
                    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)
                        <div class="px-2 py-3">{{ $weekday }}</div>
                    @endforeach
                </div>
                <div class="grid grid-cols-7">
                    @foreach ($calendarDates as $calendarDate)
                        @php($daySchedules = $schedules->get($calendarDate->toDateString(), collect()))
                        <div class="min-h-32 border-b border-r border-slate-100 p-2 {{ $calendarDate->month === $anchor->month ? 'bg-white' : 'bg-slate-50 text-slate-400' }}">
                            <time datetime="{{ $calendarDate->toDateString() }}" class="mb-2 block text-xs font-semibold">
                                {{ $calendarDate->format('j') }}
                            </time>
                            <div class="space-y-1">
                                @foreach ($daySchedules->take(3) as $schedule)
                                    @php($scheduleColor = match($schedule->status) { 'available' => 'bg-teal-50 text-teal-800', 'on_leave' => 'bg-amber-50 text-amber-800', 'cancelled' => 'bg-rose-50 text-rose-800', default => 'bg-slate-100 text-slate-700' })
                                    @can('schedules.manage')
                                        <a href="{{ route('schedules.edit', $schedule) }}" class="block truncate rounded-md px-1.5 py-1 text-[10px] {{ $scheduleColor }}"
                                           title="{{ $schedule->doctor->name }} · {{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}">
                                            {{ substr($schedule->start_time, 0, 5) }} {{ $schedule->doctor->name }}
                                        </a>
                                    @else
                                        <span class="block truncate rounded-md px-1.5 py-1 text-[10px] {{ $scheduleColor }}"
                                              title="{{ $schedule->doctor->name }} · {{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}">
                                            {{ substr($schedule->start_time, 0, 5) }} {{ $schedule->doctor->name }}
                                        </span>
                                    @endcan
                                @endforeach
                                @if ($daySchedules->count() > 3)
                                    <p class="px-1 text-[10px] font-medium text-slate-500">+{{ $daySchedules->count() - 3 }} jadwal</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        <div class="space-y-4">
            @forelse ($schedules as $date => $daySchedules)
                <section class="app-card">
                    <h3 class="mb-2 text-sm font-semibold text-slate-700">{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l, d F Y') }}</h3>
                    <div class="space-y-2">
                        @foreach ($daySchedules as $schedule)
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 py-2 text-sm last:border-0">
                                <div>
                                    <p class="font-medium text-slate-800">{{ $schedule->doctor->name }}</p>
                                    <p class="text-xs text-slate-500">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }} &middot; {{ $schedule->polyclinic?->name ?? $schedule->doctor->polyclinic?->name }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="app-badge {{ match($schedule->status) { 'available' => 'app-badge--success', 'on_leave' => 'app-badge--warning', 'cancelled' => 'app-badge--danger', default => 'app-badge--muted' } }}">
                                        {{ \App\Support\StatusLabel::for($schedule->status) }}
                                    </span>
                                    @can('schedules.manage')
                                        <a href="{{ route('schedules.edit', $schedule) }}" class="app-text-link">Edit</a>
                                    @endcan
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="app-empty-state">
                    <p class="text-sm font-semibold text-slate-800">Belum ada jadwal</p>
                    <p class="mt-1 text-sm text-slate-500">Tidak ada jadwal pada periode dan filter yang dipilih.</p>
                </div>
            @endforelse
        </div>
    @endif
</x-layouts.app>

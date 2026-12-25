<x-layouts.app title="Laporan Rinci">
    <div class="mx-auto max-w-6xl space-y-4">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <form method="GET" action="{{ route('reports.detailed') }}" class="flex flex-wrap items-end gap-3 rounded-2xl bg-white p-4 shadow-sm">
                <label class="text-sm text-slate-600">Dari tanggal
                    <input type="date" name="start_date" value="{{ $startDate }}" class="mt-1 block rounded-lg border-slate-300 text-sm">
                </label>
                <label class="text-sm text-slate-600">Sampai tanggal
                    <input type="date" name="end_date" value="{{ $endDate }}" class="mt-1 block rounded-lg border-slate-300 text-sm">
                </label>
                <button class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-medium text-white">Filter</button>
            </form>
            <a href="{{ route('reports.index', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="text-sm text-teal-700">Kembali ke ringkasan</a>
        </div>

        <div class="space-y-3 md:hidden">
            @forelse ($appointments as $appointment)
                <article class="rounded-2xl bg-white p-4 shadow-sm">
                    <p class="font-medium text-slate-800">{{ $appointment->patient->full_name }}</p>
                    <p class="text-xs text-slate-500">{{ $appointment->patient->medical_record_number }} · {{ $appointment->appointment_code }}</p>
                    <p class="mt-2 text-sm">{{ $appointment->doctor->name }} · {{ $appointment->polyclinic->name }}</p>
                    <p class="text-xs text-slate-500">{{ $appointment->appointment_date->format('d/m/Y') }} · {{ \App\Support\StatusLabel::for($appointment->status) }}</p>
                </article>
            @empty
                <p class="rounded-2xl bg-white p-5 text-sm text-slate-500">Tidak ada kunjungan pada rentang tanggal ini.</p>
            @endforelse
        </div>

        <div class="hidden overflow-x-auto rounded-2xl bg-white shadow-sm md:block">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Kode</th><th class="px-4 py-3">No. RM</th><th class="px-4 py-3">Pasien</th><th class="px-4 py-3">Dokter</th><th class="px-4 py-3">Poli</th><th class="px-4 py-3">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td class="px-4 py-3">{{ $appointment->appointment_date->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">{{ $appointment->appointment_code }}</td>
                            <td class="px-4 py-3">{{ $appointment->patient->medical_record_number }}</td>
                            <td class="px-4 py-3">{{ $appointment->patient->full_name }}</td>
                            <td class="px-4 py-3">{{ $appointment->doctor->name }}</td>
                            <td class="px-4 py-3">{{ $appointment->polyclinic->name }}</td>
                            <td class="px-4 py-3">{{ \App\Support\StatusLabel::for($appointment->status) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Tidak ada kunjungan pada rentang tanggal ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $appointments->links() }}
    </div>
</x-layouts.app>

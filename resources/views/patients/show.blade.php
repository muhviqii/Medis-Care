<x-layouts.app :title="$patient->full_name">
    <x-page-heading
        title="Profil pasien"
        :eyebrow="'Profil pasien · '.$patient->medical_record_number"
        :description="'NIK '.$patient->nik.' · '.$patient->age().' tahun'"
    >
        @can('update', $patient)
            <a href="{{ route('patients.edit', $patient) }}" class="app-button-primary">Edit data</a>
        @endcan
        @can('delete', $patient)
            <form method="POST" action="{{ route('patients.destroy', $patient) }}"
                  onsubmit="return confirm('Nonaktifkan pasien ini? Riwayat medis akan tetap disimpan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="app-button-danger">Nonaktifkan</button>
            </form>
        @endcan
        <a href="{{ route('patients.index') }}" class="app-button-secondary">Kembali</a>
    </x-page-heading>

    <div class="mb-6 grid gap-4 lg:grid-cols-3">
        <section class="app-card lg:col-span-2">
            <h3 class="mb-4 text-base font-semibold text-slate-900">Informasi pasien</h3>
            <dl class="grid grid-cols-1 gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Jenis kelamin</dt><dd class="mt-1 font-medium text-slate-800">{{ $patient->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Tanggal lahir</dt><dd class="mt-1 font-medium text-slate-800">{{ $patient->birth_date->translatedFormat('d F Y') }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Golongan darah</dt><dd class="mt-1 font-medium text-slate-800">{{ $patient->blood_type }}</dd></div>
                <div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Telepon</dt><dd class="mt-1 font-medium text-slate-800">{{ $patient->phone ?: 'Belum diisi' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Alergi</dt><dd class="mt-1 font-medium text-slate-800">{{ $patient->allergies ?: 'Tidak ada informasi alergi' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Alamat</dt><dd class="mt-1 font-medium text-slate-800">{{ $patient->address ?: 'Belum diisi' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Kontak darurat</dt><dd class="mt-1 font-medium text-slate-800">{{ $patient->emergency_contact_name ?: 'Belum diisi' }} <span class="font-normal text-slate-500">{{ $patient->emergency_contact_phone ? '· '.$patient->emergency_contact_phone : '' }}</span></dd></div>
            </dl>
        </section>
        <section class="app-card">
            <h3 class="mb-4 text-base font-semibold text-slate-900">Status pasien</h3>
            <span class="app-badge {{ $patient->status === 'active' ? 'app-badge--success' : 'app-badge--muted' }}">
                {{ $patient->status === 'active' ? 'Aktif' : 'Nonaktif' }}
            </span>
            @can('create', \App\Models\MedicalRecord::class)
                <a href="{{ route('medical-records.create', ['patient_id' => $patient->id]) }}"
                   class="app-button-primary mt-5 w-full">
                    Buat rekam medis
                </a>
            @endcan
        </section>
    </div>

    @can('viewAny', \App\Models\MedicalRecord::class)
    <section class="app-card mb-4">
        <h3 class="mb-4 text-base font-semibold text-slate-900">Riwayat rekam medis</h3>
        @forelse ($patient->medicalRecords as $record)
            <a href="{{ route('medical-records.show', $record) }}" class="flex items-center justify-between gap-4 border-t border-slate-100 py-3 text-sm transition hover:text-teal-800">
                <span class="font-medium text-slate-700">{{ $record->examination_date->translatedFormat('d M Y') }} <span class="font-normal text-slate-500">· {{ $record->record_code }}</span></span>
                <span class="shrink-0 text-xs font-semibold text-teal-800">Lihat detail →</span>
            </a>
        @empty
            <p class="rounded-xl bg-slate-50 px-4 py-5 text-sm text-slate-500">Belum ada rekam medis untuk pasien ini.</p>
        @endforelse
    </section>
    @endcan

    <section class="app-card">
        <h3 class="mb-4 text-base font-semibold text-slate-900">Riwayat kunjungan</h3>
        @forelse ($patient->appointments as $appointment)
            <div class="flex items-center justify-between gap-4 border-t border-slate-100 py-3 text-sm">
                <span class="font-medium text-slate-700">{{ $appointment->appointment_date->translatedFormat('d M Y') }} <span class="font-normal text-slate-500">· {{ $appointment->appointment_code }}</span></span>
                <span class="shrink-0 text-xs text-slate-500">{{ \App\Support\StatusLabel::for($appointment->status) }}</span>
            </div>
        @empty
            <p class="rounded-xl bg-slate-50 px-4 py-5 text-sm text-slate-500">Belum ada riwayat kunjungan untuk pasien ini.</p>
        @endforelse
    </section>
</x-layouts.app>

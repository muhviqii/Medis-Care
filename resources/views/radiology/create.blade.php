<x-layouts.app title="Permintaan Radiologi">
    <x-page-heading title="Permintaan radiologi" eyebrow="Layanan diagnostik" description="Ajukan pemeriksaan radiologi untuk pasien berdasarkan rekam medis.">
        <a href="{{ route('medical-records.show', $medicalRecord) }}" class="app-button-secondary">Kembali ke rekam medis</a>
    </x-page-heading>

    <div class="app-form-card max-w-lg">
        <h2 class="font-semibold text-slate-800 mb-1">Permintaan Pemeriksaan Radiologi</h2>
        <p class="text-xs text-slate-500 mb-4">Pasien: {{ $medicalRecord->patient->full_name }}</p>
        <form method="POST" action="{{ route('radiology.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="medical_record_id" value="{{ $medicalRecord->id }}">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Pemeriksaan <span class="text-red-500">*</span></label>
                <input type="text" name="examination_type" placeholder="Rontgen Thorax, USG, CT Scan, dsb" required class="w-full rounded-xl border-slate-300 text-sm py-3 px-4">
            </div>
            <button type="submit" class="app-button-primary w-full">Ajukan permintaan</button>
        </form>
    </div>
</x-layouts.app>

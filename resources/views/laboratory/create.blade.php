<x-layouts.app title="Permintaan Laboratorium">
    <x-page-heading title="Permintaan laboratorium" eyebrow="Layanan diagnostik" description="Ajukan pemeriksaan untuk pasien berdasarkan rekam medis.">
        <a href="{{ route('medical-records.show', $medicalRecord) }}" class="app-button-secondary">Kembali ke rekam medis</a>
    </x-page-heading>

    <div class="app-form-card max-w-lg">
        <h2 class="font-semibold text-slate-800 mb-1">Permintaan Pemeriksaan Laboratorium</h2>
        <p class="text-xs text-slate-500 mb-4">Pasien: {{ $medicalRecord->patient->full_name }}</p>
        <form method="POST" action="{{ route('laboratory.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="medical_record_id" value="{{ $medicalRecord->id }}">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Pemeriksaan <span class="text-red-500">*</span></label>
                <input type="text" name="examination_type" placeholder="Darah Lengkap, Urine, dsb" required class="w-full rounded-xl border-slate-300 text-sm py-3 px-4">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Catatan</label>
                <textarea name="notes" rows="2" class="w-full rounded-xl border-slate-300 text-sm py-3 px-4"></textarea>
            </div>
            <button type="submit" class="app-button-primary w-full">Ajukan permintaan</button>
        </form>
    </div>
</x-layouts.app>

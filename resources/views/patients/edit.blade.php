<x-layouts.app title="Edit Pasien">
    <x-page-heading
        title="Perbarui data pasien"
        :eyebrow="$patient->medical_record_number"
        description="Pastikan perubahan identitas dan kontak sudah benar sebelum disimpan."
    >
        <a href="{{ route('patients.show', $patient) }}" class="app-button-secondary">Kembali ke detail</a>
    </x-page-heading>

    <div class="app-form-card">
        <form method="POST" action="{{ route('patients.update', $patient) }}" class="space-y-4">
            @csrf
            @method('PUT')
            @include('patients._form')
            <div class="app-form-actions">
                <a href="{{ route('patients.show', $patient) }}" class="app-button-secondary">Batal</a>
                <button type="submit" class="app-button-primary">Simpan perubahan</button>
            </div>
        </form>
    </div>
</x-layouts.app>

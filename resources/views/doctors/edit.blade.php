<x-layouts.app title="Edit Dokter">
    <x-page-heading
        title="Perbarui profil dokter"
        :eyebrow="$doctor->doctor_code"
        description="Perbarui informasi praktik, kontak, dan status dokter."
    >
        <a href="{{ route('doctors.show', $doctor) }}" class="app-button-secondary">Kembali ke profil</a>
    </x-page-heading>

    <div class="app-form-card">
        <form method="POST" action="{{ route('doctors.update', $doctor) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            @include('doctors._form')
            <div class="app-form-actions">
                <a href="{{ route('doctors.show', $doctor) }}" class="app-button-secondary">Batal</a>
                <button type="submit" class="app-button-primary">Simpan perubahan</button>
            </div>
        </form>
    </div>
</x-layouts.app>

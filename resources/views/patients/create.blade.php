<x-layouts.app title="Tambah Pasien">
    <x-page-heading
        title="Informasi pasien baru"
        eyebrow="Manajemen pasien"
        description="Lengkapi identitas dan informasi kontak pasien."
    >
        <a href="{{ route('patients.index') }}" class="app-button-secondary">Kembali ke daftar</a>
    </x-page-heading>

    <div class="app-form-card">
        <form method="POST" action="{{ route('patients.store') }}" class="space-y-4">
            @csrf
            @include('patients._form')
            <div class="app-form-actions">
                <a href="{{ route('patients.index') }}" class="app-button-secondary">Batal</a>
                <button type="submit" class="app-button-primary">Simpan pasien</button>
            </div>
        </form>
    </div>
</x-layouts.app>

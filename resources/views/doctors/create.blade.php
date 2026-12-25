<x-layouts.app title="Tambah Dokter">
    <x-page-heading
        title="Profil dokter baru"
        eyebrow="Tenaga medis"
        description="Tambahkan profil dan informasi kredensial dokter."
    >
        <a href="{{ route('doctors.index') }}" class="app-button-secondary">Kembali ke daftar</a>
    </x-page-heading>

    <div class="app-form-card">
        <form method="POST" action="{{ route('doctors.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @include('doctors._form')
            <div class="app-form-actions">
                <a href="{{ route('doctors.index') }}" class="app-button-secondary">Batal</a>
                <button type="submit" class="app-button-primary">Simpan dokter</button>
            </div>
        </form>
    </div>
</x-layouts.app>

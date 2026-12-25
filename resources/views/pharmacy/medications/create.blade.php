<x-layouts.app title="Tambah Obat">
    <x-page-heading
        title="Informasi obat baru"
        eyebrow="Farmasi"
        description="Masukkan informasi produk dan stok awal."
    >
        <a href="{{ route('medications.index') }}" class="app-button-secondary">Kembali ke katalog</a>
    </x-page-heading>

    <div class="app-form-card max-w-3xl">
        <form method="POST" action="{{ route('medications.store') }}" class="space-y-4">
            @csrf
            @include('pharmacy.medications._form')
            <div class="app-form-actions">
                <a href="{{ route('medications.index') }}" class="app-button-secondary">Batal</a>
                <button type="submit" class="app-button-primary">Simpan obat</button>
            </div>
        </form>
    </div>
</x-layouts.app>

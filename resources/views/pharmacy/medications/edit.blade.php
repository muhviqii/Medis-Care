<x-layouts.app title="Edit Obat">
    <x-page-heading
        title="Perbarui informasi obat"
        :eyebrow="$medication->code"
        description="Periksa kembali harga, jumlah stok, dan status obat."
    >
        <a href="{{ route('medications.index') }}" class="app-button-secondary">Kembali ke katalog</a>
    </x-page-heading>

    <div class="app-form-card max-w-3xl">
        <form method="POST" action="{{ route('medications.update', $medication) }}" class="space-y-4">
            @csrf @method('PUT')
            @include('pharmacy.medications._form')
            <div class="app-form-actions">
                <a href="{{ route('medications.index') }}" class="app-button-secondary">Batal</a>
                <button type="submit" class="app-button-primary">Simpan perubahan</button>
            </div>
        </form>
    </div>
</x-layouts.app>

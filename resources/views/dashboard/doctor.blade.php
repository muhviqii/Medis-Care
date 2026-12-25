<x-layouts.app title="Dashboard Dokter">
    <div class="mb-4 rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="font-semibold text-slate-800 mb-2">Selamat datang, {{ $user->name }}</h2>
        <p class="text-sm text-slate-500">Ringkasan operasional rumah sakit. Data pasien individual tetap tersedia sesuai izin rekam medis Anda.</p>
    </div>
    @include('dashboard._overview')
</x-layouts.app>

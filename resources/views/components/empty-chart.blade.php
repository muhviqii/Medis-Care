@props([
    'title' => 'Belum ada aktivitas pada periode ini',
    'description' => 'Grafik akan terisi setelah kunjungan atau pembayaran tercatat.',
])

<div class="chart-empty-state flex min-h-64 flex-col items-center justify-center rounded-xl px-5 py-8 text-center sm:min-h-72">
    <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-teal-700" aria-hidden="true">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 14l4-4 3 3 6-7" />
        </svg>
    </span>
    <p class="text-sm font-semibold text-slate-800">{{ $title }}</p>
    <p class="mt-1 max-w-xs text-xs leading-5 text-slate-500">{{ $description }}</p>
</div>

<x-layouts.app title="Audit Log">
    <div class="mx-auto max-w-6xl space-y-4">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="grid grid-cols-2 gap-3 rounded-2xl bg-white p-4 shadow-sm md:grid-cols-6">
            <label class="text-xs text-slate-600">Modul
                <select name="module" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                    <option value="">Semua modul</option>
                    @foreach ($modules as $module)
                        <option value="{{ $module }}" @selected(request('module') === $module)>{{ $module }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-xs text-slate-600">Aksi
                <input name="action" value="{{ request('action') }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm" placeholder="Cari aksi">
            </label>
            <label class="text-xs text-slate-600">Pengguna
                <select name="user_id" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                    <option value="">Semua pengguna</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-xs text-slate-600">Dari
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
            </label>
            <label class="text-xs text-slate-600">Sampai
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
            </label>
            <div class="flex items-end gap-2">
                <button class="rounded-xl bg-teal-700 px-4 py-2 text-sm font-medium text-white">Filter</button>
                <a href="{{ route('audit-logs.index') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">Reset</a>
            </div>
        </form>

        <div class="space-y-3 md:hidden">
            @forelse ($logs as $log)
                <article class="rounded-2xl bg-white p-4 shadow-sm">
                    <p class="font-medium text-slate-800">{{ $log->action }}</p>
                    <p class="text-xs text-slate-500">{{ $log->module }} · {{ $log->created_at->format('d/m/Y H:i:s') }}</p>
                    <p class="mt-2 text-sm">{{ $log->user?->name ?? 'Pengguna dihapus' }} <span class="text-slate-500">({{ $log->role_snapshot ?? '—' }})</span></p>
                    <p class="text-xs text-slate-500">Record: {{ $log->record_id ?? '—' }} · IP: {{ $log->ip_address ?? '—' }}</p>
                </article>
            @empty
                <p class="rounded-2xl bg-white p-5 text-sm text-slate-500">Belum ada aktivitas yang cocok.</p>
            @endforelse
        </div>

        <div class="hidden overflow-x-auto rounded-2xl bg-white shadow-sm md:block">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr><th class="px-4 py-3">Waktu</th><th class="px-4 py-3">Pengguna</th><th class="px-4 py-3">Role</th><th class="px-4 py-3">Aksi</th><th class="px-4 py-3">Modul</th><th class="px-4 py-3">Record</th><th class="px-4 py-3">IP</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td class="px-4 py-3">{{ $log->user?->name ?? 'Pengguna dihapus' }}</td>
                            <td class="px-4 py-3">{{ $log->role_snapshot ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $log->action }}</td>
                            <td class="px-4 py-3">{{ $log->module }}</td>
                            <td class="px-4 py-3">{{ $log->record_id ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada aktivitas yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $logs->links() }}
    </div>
</x-layouts.app>

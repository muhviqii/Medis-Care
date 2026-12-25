<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} - MedisCare</title>
    <meta name="theme-color" content="#0f766e">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/mediscare-mark.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 pb-24 md:pb-0" x-data="{ mobileMenuOpen: false }" @keydown.escape.window="mobileMenuOpen = false">
    <a href="#main-content" class="sr-only z-50 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-teal-800 shadow focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
        Lewati ke konten
    </a>
    @php
        $navigationUser = auth()->user();
        $navigationUser->loadMissing('role.permissions');
        $isSuperAdmin = $navigationUser->hasRole('super_admin');
        $unreadNotificationsCount = $navigationUser->unreadNotifications()->count();
        $canNavigate = static fn (string $permission): bool => $isSuperAdmin
            || ($navigationUser->role?->permissions->contains('slug', $permission) ?? false);
        $navigationItems = [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'visible' => true],
            ['route' => 'patients.index', 'label' => 'Pasien', 'visible' => $canNavigate('patients.view')],
            ['route' => 'doctors.index', 'label' => 'Dokter', 'visible' => true],
            ['route' => 'schedules.index', 'label' => 'Jadwal', 'visible' => true],
            ['route' => 'registration.index', 'label' => 'Pendaftaran', 'visible' => $canNavigate('registrations.manage')],
            ['route' => 'queue.index', 'label' => 'Antrean', 'visible' => $canNavigate('queues.manage')],
            ['route' => 'outpatient.index', 'label' => 'Rawat Jalan', 'visible' => true],
            ['route' => 'inpatient.index', 'label' => 'Rawat Inap', 'visible' => $canNavigate('admissions.manage')],
            ['route' => 'rooms.index', 'label' => 'Kamar & Bed', 'visible' => true],
            ['route' => 'medications.index', 'label' => 'Farmasi', 'visible' => $canNavigate('pharmacy.manage')],
            ['route' => 'laboratory.index', 'label' => 'Laboratorium', 'visible' => $canNavigate('laboratory.manage')],
            ['route' => 'radiology.index', 'label' => 'Radiologi', 'visible' => $canNavigate('radiology.manage')],
            ['route' => 'invoices.index', 'label' => 'Tagihan', 'visible' => $canNavigate('billing.manage')],
            ['route' => 'reports.index', 'label' => 'Laporan', 'visible' => $navigationUser->can('reports.view-aggregate')],
            ['route' => 'audit-logs.index', 'label' => 'Audit Log', 'visible' => $navigationUser->can('audit-logs.view')],
            ['route' => 'notifications.index', 'label' => 'Notifikasi', 'visible' => true],
            ['route' => 'profile.show', 'label' => 'Profil', 'visible' => true],
        ];
        $mobilePinnedRoutes = ['dashboard', 'patients.index', 'queue.index', 'notifications.index'];
    @endphp

    <aside class="fixed inset-y-0 z-30 hidden w-64 flex-col border-r border-slate-200 bg-white shadow-sm md:flex">
        <a href="{{ route('dashboard') }}" class="flex h-20 shrink-0 items-center gap-3 border-b border-slate-100 px-6">
            <img src="{{ asset('images/mediscare-mark.png') }}" alt="" width="40" height="40" class="h-10 w-10 shrink-0 rounded-xl object-contain">
            <span>
                <span class="block text-base font-bold tracking-tight text-slate-900">MedisCare</span>
                <span class="block text-[11px] font-medium uppercase tracking-[0.12em] text-slate-400">Sistem Informasi</span>
            </span>
        </a>
        <div class="shrink-0 px-6 pb-2 pt-6 text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Menu utama</div>
        <nav aria-label="Navigasi utama" class="min-h-0 flex-1 space-y-1 overflow-y-auto overscroll-contain px-3 pb-4 text-sm">
            @foreach ($navigationItems as $item)
                @if ($item['visible'])
                    <a href="{{ route($item['route']) }}"
                       @if (request()->routeIs($item['route'])) aria-current="page" @endif
                       class="app-nav-link flex min-h-11 items-center gap-3 rounded-xl px-3 py-2 text-slate-600">
                        <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs($item['route']) ? 'bg-teal-600' : 'bg-slate-300' }}" aria-hidden="true"></span>
                        <span>{{ $item['label'] }}</span>
                        @if ($item['route'] === 'notifications.index' && $unreadNotificationsCount > 0)
                            <span class="ml-auto rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-700">{{ $unreadNotificationsCount }}</span>
                        @endif
                    </a>
                @endif
            @endforeach
        </nav>
        <div class="shrink-0 border-t border-slate-100 p-4">
            <div class="mb-3 flex items-center gap-3 px-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-teal-50 text-xs font-semibold text-teal-800">
                    {{ strtoupper(substr($navigationUser->name, 0, 1)) }}
                </span>
                <span class="min-w-0">
                    <span class="block truncate text-xs font-semibold text-slate-800">{{ $navigationUser->name }}</span>
                    <span class="block truncate text-[11px] text-slate-500">{{ $navigationUser->role?->name }}</span>
                </span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
            @csrf
                <button class="min-h-10 w-full rounded-lg px-3 text-left text-xs font-medium text-slate-500 transition hover:bg-rose-50 hover:text-rose-700">Keluar dari akun</button>
            </form>
        </div>
    </aside>

    <div class="md:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/95 px-4 shadow-sm backdrop-blur sm:px-6 lg:px-8">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-teal-700">MedisCare SIMRS</p>
                <h1 class="text-base font-semibold leading-5 text-slate-900">{{ $title ?? 'Dashboard' }}</h1>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden text-right sm:block">
                    <span class="block text-xs font-semibold text-slate-800">{{ $navigationUser->name }}</span>
                    <span class="block text-[11px] text-slate-500">{{ $navigationUser->role?->name }}</span>
                </span>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-teal-50 text-xs font-semibold text-teal-800" aria-hidden="true">
                    {{ strtoupper(substr($navigationUser->name, 0, 1)) }}
                </span>
            </div>
        </header>

        <main id="main-content" class="mx-auto min-h-[calc(100vh-4rem)] max-w-screen-2xl p-4 sm:p-6 lg:p-8">
            @if (session('status'))
                <div role="status" class="mb-5 rounded-xl border border-teal-100 bg-teal-50 px-4 py-3 text-sm text-teal-900 shadow-sm">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" aria-live="assertive" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">
                    <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>

    <div x-cloak x-show="mobileMenuOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/30 md:hidden" @click="mobileMenuOpen = false" aria-hidden="true"></div>
    <div id="mobile-menu" x-cloak x-show="mobileMenuOpen" x-transition class="fixed inset-x-3 bottom-20 z-50 max-h-[70vh] overflow-y-auto rounded-2xl border border-slate-200 bg-white p-3 shadow-2xl md:hidden" @click.outside="mobileMenuOpen = false">
        <div class="flex items-center justify-between px-2 pb-2 pt-1">
            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-400">Semua menu</p>
            <button type="button" class="min-h-9 rounded-lg px-2 text-xs font-medium text-slate-500 hover:bg-slate-100" @click="mobileMenuOpen = false">Tutup</button>
        </div>
        <nav aria-label="Navigasi lainnya" class="grid grid-cols-2 gap-1">
            @foreach ($navigationItems as $item)
                @if ($item['visible'] && ! in_array($item['route'], $mobilePinnedRoutes, true))
                    <a href="{{ route($item['route']) }}"
                       @if (request()->routeIs($item['route'])) aria-current="page" @endif
                       class="app-nav-link flex min-h-11 items-center rounded-xl px-3 text-sm text-slate-600">
                        {{ $item['label'] }}
                        @if ($item['route'] === 'notifications.index' && $unreadNotificationsCount > 0)
                            <span class="ml-auto rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-700">{{ $unreadNotificationsCount }}</span>
                        @endif
                    </a>
                @endif
            @endforeach
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-slate-100 pt-2">
            @csrf
            <button class="min-h-11 w-full rounded-xl px-3 text-left text-sm font-medium text-rose-700 hover:bg-rose-50">Keluar dari akun</button>
        </form>
    </div>
    <nav aria-label="Navigasi mobile" class="mobile-bottom-nav fixed inset-x-0 bottom-0 z-30 border-t border-slate-200 bg-white/95 backdrop-blur md:hidden">
        <div class="mx-auto flex max-w-lg items-stretch justify-around px-2 pt-1">
            @foreach ($navigationItems as $item)
                @if ($item['visible'] && in_array($item['route'], $mobilePinnedRoutes, true))
                    <a href="{{ route($item['route']) }}"
                       @if (request()->routeIs($item['route'])) aria-current="page" @endif
                       class="flex min-h-14 min-w-14 flex-1 flex-col items-center justify-center gap-0.5 rounded-xl px-2 text-[10px] font-medium {{ request()->routeIs($item['route']) ? 'text-teal-700' : 'text-slate-500' }}">
                        <span>{{ $item['label'] }}</span>
                        @if ($item['route'] === 'notifications.index' && $unreadNotificationsCount > 0)
                            <span class="rounded-full bg-rose-50 px-1.5 text-[9px] font-semibold text-rose-700">{{ $unreadNotificationsCount }}</span>
                        @endif
                    </a>
                @endif
            @endforeach
            <button type="button" class="flex min-h-14 min-w-14 flex-1 flex-col items-center justify-center gap-0.5 rounded-xl px-2 text-[10px] font-medium text-slate-500 hover:bg-slate-50"
                    aria-controls="mobile-menu" :aria-expanded="mobileMenuOpen" @click="mobileMenuOpen = !mobileMenuOpen">
                <span>Menu</span>
            </button>
        </div>
    </nav>
</body>
</html>

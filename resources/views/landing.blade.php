<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="MedisCare SIMRS menghubungkan alur administrasi dan layanan klinis rumah sakit dalam satu platform.">
    <meta name="theme-color" content="#0b3b2e">
    <meta property="og:type" content="website">
    <meta property="og:title" content="MedisCare SIMRS | Platform Layanan Rumah Sakit">
    <meta property="og:description" content="Satu platform untuk mendukung alur administrasi dan layanan klinis rumah sakit.">
    <title>MedisCare SIMRS - Sistem Informasi Rumah Sakit</title>
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/mediscare-mark.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="landing-page min-h-screen antialiased">
    <a href="#main-content" class="sr-only z-50 rounded-lg bg-white px-4 py-2 text-sm font-semibold text-emerald-900 shadow focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
        Lewati ke konten
    </a>

    <header class="landing-header border-b border-[#8c7a4c] text-[#eee6d3]">
        <nav aria-label="Navigasi utama" class="landing-nav mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-3.5 sm:px-8 lg:px-10">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 sm:gap-3" aria-label="MedisCare beranda">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#fffdf8] sm:h-11 sm:w-11">
                <img src="{{ asset('images/mediscare-mark.png') }}" alt="" width="40" height="40" class="h-9 w-9 object-contain sm:h-10 sm:w-10">
                </span>
            <span class="landing-display text-[1.55rem] font-bold leading-none text-[#d9bc7a] sm:text-[1.8rem]">MedisCare</span>
            </a>

            <div class="hidden items-center gap-7 text-sm md:flex">
                <a href="#layanan" class="py-2 text-[#eee6d3] transition hover:text-[#d9bc7a]">Modul</a>
                <a href="#alur" class="py-2 text-[#eee6d3] transition hover:text-[#d9bc7a]">Alur kerja</a>
                <a href="#keunggulan" class="py-2 text-[#eee6d3] transition hover:text-[#d9bc7a]">Keunggulan</a>
                <a href="#tentang" class="py-2 text-[#eee6d3] transition hover:text-[#d9bc7a]">Tentang</a>
                <a href="#faq" class="py-2 text-[#eee6d3] transition hover:text-[#d9bc7a]">FAQ</a>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <details class="relative md:hidden">
                    <summary class="landing-menu-trigger flex min-h-11 cursor-pointer list-none items-center rounded-lg border border-[#8c7a4c] px-3 text-sm text-[#eee6d3]">
                        Menu
                    </summary>
                    <div class="absolute right-0 top-full z-30 mt-2 grid min-w-44 gap-1 border border-[#8c7a4c] bg-[#0b3b2e] p-2 text-sm shadow-lg">
                        <a href="#layanan" class="px-3 py-2 hover:bg-white/10">Modul</a>
                        <a href="#alur" class="px-3 py-2 hover:bg-white/10">Alur kerja</a>
                        <a href="#keunggulan" class="px-3 py-2 hover:bg-white/10">Keunggulan</a>
                        <a href="#tentang" class="px-3 py-2 hover:bg-white/10">Tentang</a>
                        <a href="#faq" class="px-3 py-2 hover:bg-white/10">FAQ</a>
                    </div>
                </details>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                   aria-label="{{ auth()->check() ? 'Dashboard staf' : 'Login staf' }}"
                   class="landing-button landing-button--primary inline-flex min-h-11 items-center justify-center px-3 text-sm font-medium sm:px-5">
                    <span class="sm:hidden">{{ auth()->check() ? 'Dasbor' : 'Masuk' }}</span>
                    <span class="hidden sm:inline">{{ auth()->check() ? 'Dashboard staf' : 'Login staf' }}</span>
                </a>
            </div>
        </nav>
    </header>

    <main id="main-content">
        <section class="landing-hero text-[#eee6d3]">
            <div class="landing-hero__grid mx-auto grid max-w-7xl items-center gap-12 px-5 py-16 sm:px-8 sm:py-20 lg:grid-cols-[1.1fr_0.9fr] lg:gap-16 lg:px-10 lg:py-24">
                <div>
                    <p class="landing-kicker">Platform digital layanan rumah sakit</p>
                    <h1 class="mt-4 max-w-3xl text-5xl font-semibold leading-[1.02] text-[#fbf6e9] sm:text-6xl lg:text-6xl xl:text-7xl">
                        Layanan rumah sakit, terhubung dalam satu platform.
                    </h1>
                    <p class="mt-6 max-w-2xl text-base font-light leading-7 text-[#eee6d3]/85 sm:text-lg sm:leading-8">
                        MedisCare SIMRS menyatukan alur administrasi dan layanan klinis—dari pendaftaran hingga pelaporan—dalam satu sistem yang mendukung koordinasi antartim.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                           class="landing-button landing-button--primary inline-flex min-h-12 items-center justify-center px-6 text-sm font-medium">
                            {{ auth()->check() ? 'Buka dashboard staf' : 'Masuk ke portal staf' }}
                            <span class="ml-2" aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="#layanan" class="landing-button landing-button--secondary inline-flex min-h-12 items-center justify-center px-6 text-sm font-medium">
                            Jelajahi platform
                        </a>
                    </div>
                    <p class="mt-6 flex items-center gap-2 text-sm text-[#eee6d3]/75">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#d9bc7a]" aria-hidden="true"></span>
                        Akses portal tersedia bagi staf dengan akun terdaftar.
                    </p>
                </div>

                <figure class="landing-hero__visual">
                    <img src="{{ asset('images/mediscare-trusted-healthcare.jpeg') }}"
                         alt="MedisCare - Layanan Kesehatan Tepercaya"
                         width="768"
                         height="768"
                         fetchpriority="high"
                         class="landing-hero__image">
                </figure>
            </div>
            <div class="landing-hero__principles mx-auto grid max-w-7xl sm:grid-cols-3">
                <p><span aria-hidden="true">01</span> Alur layanan terhubung</p>
                <p><span aria-hidden="true">02</span> Akses sesuai peran</p>
                <p><span aria-hidden="true">03</span> Portal khusus staf</p>
            </div>
        </section>

        <section id="tentang" class="scroll-mt-24 px-5 py-16 sm:px-8 sm:py-20 lg:px-10">
            <div class="mx-auto grid max-w-7xl gap-6 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
                <div>
                    <p class="text-xs font-medium uppercase tracking-[0.22em] text-[#6d5320]">Tentang MedisCare</p>
                    <h2 class="mt-2 text-4xl font-semibold leading-tight text-[#16261f] sm:text-5xl">Teknologi untuk mendukung koordinasi layanan.</h2>
                </div>
                <div class="max-w-3xl text-[#4f5f57]">
                    <p class="text-base leading-8">
                        MedisCare adalah platform Sistem Informasi Manajemen Rumah Sakit yang menyatukan alur kerja administrasi dan operasional klinis. Setiap modul dirancang untuk membantu unit rumah sakit bekerja dengan informasi yang lebih terstruktur.
                    </p>
                    <p class="mt-4 text-sm leading-7">
                        Akses ke data dan fitur di dalam sistem dibatasi sesuai peran pengguna. MedisCare juga menyediakan pencatatan aktivitas untuk mendukung peninjauan perubahan pada proses tertentu.
                    </p>
                </div>
            </div>
        </section>

        <section id="layanan" class="scroll-mt-24 bg-[#fffdf8] px-5 py-16 sm:px-8 sm:py-20 lg:px-10">
            <div class="mx-auto max-w-7xl">
                <p class="text-xs font-medium uppercase tracking-[0.22em] text-[#6d5320]">Modul MedisCare</p>
                <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <h2 class="max-w-2xl text-4xl font-semibold leading-tight text-[#16261f] sm:text-5xl">Proses penting, dalam satu sistem.</h2>
                    <p class="max-w-lg text-sm leading-6 text-[#4f5f57]">Modul untuk mendukung pengelolaan layanan dan aktivitas operasional rumah sakit.</p>
                </div>
                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <article class="landing-card p-6 transition hover:-translate-y-0.5">
                        <p class="landing-display text-4xl text-[#6d5320]">01</p>
                        <h3 class="mt-2 text-3xl font-semibold text-[#16261f]">Pendaftaran & antrean</h3>
                        <p class="mt-2 text-sm leading-6 text-[#4f5f57]">Pencatatan kunjungan, pengaturan poli, dan pengelolaan antrean pasien.</p>
                    </article>
                    <article class="landing-card p-6 transition hover:-translate-y-0.5">
                        <p class="landing-display text-4xl text-[#6d5320]">02</p>
                        <h3 class="mt-2 text-3xl font-semibold text-[#16261f]">Rekam medis</h3>
                        <p class="mt-2 text-sm leading-6 text-[#4f5f57]">Dokumentasi pemeriksaan dengan pembatasan akses berdasarkan peran.</p>
                    </article>
                    <article class="landing-card p-6 transition hover:-translate-y-0.5">
                        <p class="landing-display text-4xl text-[#6d5320]">03</p>
                        <h3 class="mt-2 text-3xl font-semibold text-[#16261f]">Rawat jalan & inap</h3>
                        <p class="mt-2 text-sm leading-6 text-[#4f5f57]">Dukungan alur kunjungan, admisi, pemulangan, kamar, dan tempat tidur.</p>
                    </article>
                    <article class="landing-card p-6 transition hover:-translate-y-0.5">
                        <p class="landing-display text-4xl text-[#6d5320]">04</p>
                        <h3 class="mt-2 text-3xl font-semibold text-[#16261f]">Farmasi</h3>
                        <p class="mt-2 text-sm leading-6 text-[#4f5f57]">Pengelolaan data obat, resep, dan pencatatan penyerahan obat.</p>
                    </article>
                    <article class="landing-card p-6 transition hover:-translate-y-0.5">
                        <p class="landing-display text-4xl text-[#6d5320]">05</p>
                        <h3 class="mt-2 text-3xl font-semibold text-[#16261f]">Laboratorium & radiologi</h3>
                        <p class="mt-2 text-sm leading-6 text-[#4f5f57]">Pencatatan permintaan dan hasil layanan penunjang medis.</p>
                    </article>
                    <article class="landing-card p-6 transition hover:-translate-y-0.5">
                        <p class="landing-display text-4xl text-[#6d5320]">06</p>
                        <h3 class="mt-2 text-3xl font-semibold text-[#16261f]">Tagihan & laporan</h3>
                        <p class="mt-2 text-sm leading-6 text-[#4f5f57]">Administrasi pembayaran serta ringkasan operasional sesuai hak akses.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="alur" class="scroll-mt-24 bg-[#efe8d8] px-5 py-16 sm:px-8 sm:py-20 lg:px-10">
            <div class="mx-auto max-w-7xl">
                <p class="text-xs font-medium uppercase tracking-[0.22em] text-[#6d5320]">Alur kerja</p>
                <h2 class="mt-2 max-w-3xl text-4xl font-semibold leading-tight text-[#16261f] sm:text-5xl">Dari kunjungan hingga tindak lanjut.</h2>
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <article class="border-t border-[#b99a55] pt-4">
                        <p class="landing-display text-5xl text-[#6d5320]">1</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#16261f]">Pendaftaran</h3>
                        <p class="mt-1 text-sm leading-6 text-[#4f5f57]">Data kunjungan dicatat dan diarahkan ke poli yang dipilih.</p>
                    </article>
                    <article class="border-t border-[#b99a55] pt-4">
                        <p class="landing-display text-5xl text-[#6d5320]">2</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#16261f]">Antrean & layanan</h3>
                        <p class="mt-1 text-sm leading-6 text-[#4f5f57]">Tim mengelola antrean dan proses kunjungan pasien.</p>
                    </article>
                    <article class="border-t border-[#b99a55] pt-4">
                        <p class="landing-display text-5xl text-[#6d5320]">3</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#16261f]">Pemeriksaan</h3>
                        <p class="mt-1 text-sm leading-6 text-[#4f5f57]">Informasi pemeriksaan didokumentasikan dalam rekam medis.</p>
                    </article>
                    <article class="border-t border-[#b99a55] pt-4">
                        <p class="landing-display text-5xl text-[#6d5320]">4</p>
                        <h3 class="mt-2 text-2xl font-semibold text-[#16261f]">Administrasi</h3>
                        <p class="mt-1 text-sm leading-6 text-[#4f5f57]">Layanan penunjang dan administrasi ditindaklanjuti sesuai proses.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="keunggulan" class="scroll-mt-24 px-5 py-16 sm:px-8 sm:py-20 lg:px-10">
            <div class="mx-auto max-w-7xl">
                <div class="max-w-3xl">
                    <p class="text-xs font-medium uppercase tracking-[0.22em] text-[#6d5320]">Dirancang untuk kolaborasi</p>
                    <h2 class="mt-2 text-4xl font-semibold leading-tight text-[#16261f] sm:text-5xl">Setiap tim melihat alur yang relevan.</h2>
                    <p class="mt-4 text-sm leading-7 text-[#4f5f57] sm:text-base">
                        MedisCare menghubungkan aktivitas lintas unit, dengan akses fitur dan informasi yang disesuaikan dengan tanggung jawab pengguna.
                    </p>
                </div>
                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <article class="landing-card p-5">
                        <p class="text-xs font-medium uppercase tracking-[0.16em] text-[#6d5320]">01 · Administrasi</p>
                        <h3 class="mt-3 text-2xl font-semibold text-[#16261f]">Pendaftaran & operasional</h3>
                        <p class="mt-2 text-sm leading-6 text-[#4f5f57]">Kelola kunjungan, antrean, administrasi, dan alur harian rumah sakit.</p>
                    </article>
                    <article class="landing-card p-5">
                        <p class="text-xs font-medium uppercase tracking-[0.16em] text-[#6d5320]">02 · Tenaga medis</p>
                        <h3 class="mt-3 text-2xl font-semibold text-[#16261f]">Layanan klinis</h3>
                        <p class="mt-2 text-sm leading-6 text-[#4f5f57]">Dokumentasikan pemeriksaan dan tindak lanjut sesuai hak akses klinis.</p>
                    </article>
                    <article class="landing-card p-5">
                        <p class="text-xs font-medium uppercase tracking-[0.16em] text-[#6d5320]">03 · Manajemen</p>
                        <h3 class="mt-3 text-2xl font-semibold text-[#16261f]">Ringkasan operasional</h3>
                        <p class="mt-2 text-sm leading-6 text-[#4f5f57]">Tinjau laporan agregat untuk membantu pemantauan aktivitas.</p>
                    </article>
                    <article class="landing-card p-5">
                        <p class="text-xs font-medium uppercase tracking-[0.16em] text-[#6d5320]">04 · Pengelola</p>
                        <h3 class="mt-3 text-2xl font-semibold text-[#16261f]">Kontrol akses</h3>
                        <p class="mt-2 text-sm leading-6 text-[#4f5f57]">Kelola akses pengguna sesuai peran dan kebijakan sistem.</p>
                    </article>
                </div>
                <div class="mt-5 grid gap-4 md:grid-cols-3">
                    <div class="flex gap-3 border-t border-[#b99a55] pt-4">
                        <span class="text-lg text-[#6d5320]" aria-hidden="true">01</span>
                        <p class="text-sm leading-6 text-[#4f5f57]"><strong class="font-medium text-[#16261f]">Akses berbasis peran.</strong> Fitur dibatasi sesuai tanggung jawab pengguna.</p>
                    </div>
                    <div class="flex gap-3 border-t border-[#b99a55] pt-4">
                        <span class="text-lg text-[#6d5320]" aria-hidden="true">02</span>
                        <p class="text-sm leading-6 text-[#4f5f57]"><strong class="font-medium text-[#16261f]">Riwayat perubahan.</strong> Perubahan rekam medis memiliki catatan revisi.</p>
                    </div>
                    <div class="flex gap-3 border-t border-[#b99a55] pt-4">
                        <span class="text-lg text-[#6d5320]" aria-hidden="true">03</span>
                        <p class="text-sm leading-6 text-[#4f5f57]"><strong class="font-medium text-[#16261f]">File medis terlindungi.</strong> Hasil radiologi diakses melalui halaman terautentikasi.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="faq" class="scroll-mt-24 bg-[#fffdf8] px-5 py-16 sm:px-8 sm:py-20 lg:px-10">
            <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:gap-16">
                <div>
                    <p class="text-xs font-medium uppercase tracking-[0.22em] text-[#6d5320]">Pertanyaan umum</p>
                    <h2 class="mt-2 text-4xl font-semibold leading-tight text-[#16261f] sm:text-5xl">Tentang penggunaan MedisCare.</h2>
                    <p class="mt-4 text-sm leading-7 text-[#4f5f57]">Informasi singkat tentang portal dan akses sistem.</p>
                </div>
                <div class="space-y-3">
                    <details class="landing-faq group">
                        <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 font-medium text-[#16261f]">
                            Apakah pasien bisa mendaftar melalui halaman ini?
                            <span class="text-xl text-[#6d5320] transition group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="px-5 pb-5 text-sm leading-6 text-[#4f5f57]">
                            Belum. Halaman ini adalah profil MedisCare. Pendaftaran kunjungan saat ini dilakukan oleh staf melalui portal internal setelah login; halaman publik ini tidak mengumpulkan data pasien.
                        </p>
                    </details>
                    <details class="landing-faq group">
                        <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 font-medium text-[#16261f]">
                            Siapa yang dapat masuk ke portal staf?
                            <span class="text-xl text-[#6d5320] transition group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="px-5 pb-5 text-sm leading-6 text-[#4f5f57]">
                            Staf yang telah memiliki akun. Jika belum memiliki akses, hubungi administrator rumah sakit untuk mendapatkan bantuan.
                        </p>
                    </details>
                    <details class="landing-faq group">
                        <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 font-medium text-[#16261f]">
                            Bagaimana akses ke rekam medis dibatasi?
                            <span class="text-xl text-[#6d5320] transition group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="px-5 pb-5 text-sm leading-6 text-[#4f5f57]">
                            Akses fitur dan informasi klinis dikendalikan melalui peran dan kebijakan aplikasi. Perubahan rekam medis dicatat sebagai riwayat revisi.
                        </p>
                    </details>
                    <details class="landing-faq group">
                        <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 font-medium text-[#16261f]">
                            Modul apa saja yang tersedia?
                            <span class="text-xl text-[#6d5320] transition group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <p class="px-5 pb-5 text-sm leading-6 text-[#4f5f57]">
                            Modul yang tersedia mencakup pendaftaran, antrean, rekam medis, rawat jalan dan inap, farmasi, laboratorium, radiologi, tagihan, serta laporan operasional.
                        </p>
                    </details>
                </div>
            </div>
        </section>

        <section class="px-5 py-16 sm:px-8 sm:py-20 lg:px-10">
            <div class="landing-cta mx-auto flex max-w-7xl flex-col gap-6 px-6 py-9 text-[#eee6d3] sm:px-10 sm:py-11 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <p class="landing-kicker">Portal internal</p>
                    <h2 class="mt-2 text-4xl font-semibold text-[#fbf6e9] sm:text-5xl">Lanjutkan ke sistem MedisCare.</h2>
                    <p class="mt-2 text-sm leading-6 text-[#eee6d3]/80">Masuk menggunakan akun staf yang telah terdaftar. Belum punya akun? Hubungi administrator rumah sakit.</p>
                </div>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                   class="landing-button landing-button--primary inline-flex min-h-12 shrink-0 items-center justify-center px-6 text-sm font-medium">
                    {{ auth()->check() ? 'Buka dashboard' : 'Login staf' }}
                    <span class="ml-2" aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </section>
    </main>

    <footer class="landing-footer px-5 py-7 text-[#eee6d3] sm:px-8 lg:px-10">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="landing-display text-2xl font-bold text-[#d9bc7a]">MedisCare</p>
                <p class="mt-1 text-xs text-[#eee6d3]/70">Sistem Informasi Manajemen Rumah Sakit</p>
            </div>
            <div class="flex flex-col gap-1 text-xs sm:items-end">
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="font-medium text-[#f3dfae] hover:text-white">
                    {{ auth()->check() ? 'Dashboard staf' : 'Login staf' }}
                </a>
                <p class="text-[#eee6d3]/70">&copy; {{ date('Y') }} MedisCare SIMRS</p>
            </div>
        </div>
    </footer>
</body>
</html>

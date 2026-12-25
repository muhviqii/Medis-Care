<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'MedisCare' }} - MedisCare SIMRS</title>
    <meta name="theme-color" content="#0f766e">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/mediscare-mark.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 p-3 sm:p-6">
    <main class="mx-auto flex min-h-[calc(100vh-1.5rem)] w-full max-w-6xl items-center justify-center sm:min-h-[calc(100vh-3rem)]">
        <div class="grid w-full overflow-hidden rounded-3xl bg-white shadow-xl shadow-slate-900/10 lg:min-h-[620px] lg:grid-cols-2">
            <section class="auth-panel relative flex flex-col justify-between overflow-hidden px-6 py-7 text-white sm:px-10 sm:py-10 lg:px-14 lg:py-14">
                <div class="relative z-10">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-3" aria-label="MedisCare beranda">
                        <img src="{{ asset('images/mediscare-logo.png') }}" alt="MedisCare — Medical Care Platform" width="176" height="141" class="w-40 rounded-xl shadow-lg shadow-slate-950/10 sm:w-44">
                    </a>
                    <div class="mt-6 max-w-md sm:mt-8 lg:mt-12">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-teal-100">SIMRS terpadu</p>
                        <h1 class="mt-3 text-2xl font-semibold leading-tight tracking-tight sm:text-3xl lg:text-4xl">Layanan kesehatan, dalam satu alur kerja.</h1>
                        <p class="mt-4 max-w-sm text-sm leading-6 text-teal-50/90">Kelola aktivitas operasional rumah sakit melalui satu sistem yang terstruktur dan mudah digunakan.</p>
                    </div>
                </div>
                <div class="relative z-10 mt-7 hidden space-y-3 text-sm text-teal-50 sm:block lg:mt-12">
                    <p class="flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-teal-200"></span> Akses fitur sesuai peran pengguna</p>
                    <p class="flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-teal-200"></span> Informasi operasional terhubung</p>
                    <p class="flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-teal-200"></span> Ringkasan aktivitas dalam satu dashboard</p>
                </div>
                <p class="relative z-10 mt-5 text-[11px] text-teal-100/80 lg:mt-10">MedisCare SIMRS <span aria-hidden="true">&middot;</span> Portal staf</p>
            </section>

            <section class="flex items-center justify-center px-5 py-8 sm:px-10 sm:py-12 lg:px-14">
                <div class="w-full max-w-md">
                    <div class="mb-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-teal-700">Portal staf</p>
                    </div>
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
                    <p class="mt-8 text-center text-[11px] leading-5 text-slate-400">Akses ini hanya untuk pengguna MedisCare yang terdaftar.</p>
                </div>
            </section>
        </div>
    </main>
</body>
</html>

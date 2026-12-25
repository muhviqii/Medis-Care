<x-layouts.guest title="Login">
    <h2 class="text-xl font-semibold tracking-tight text-slate-900">Masuk ke akun Anda</h2>
    <p class="mt-1 text-sm text-slate-500">Masukkan kredensial untuk melanjutkan ke dashboard.</p>

    @if (session('status'))
        <div role="status" class="mt-5 rounded-xl border border-teal-100 bg-teal-50 px-4 py-3 text-sm text-teal-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full text-sm px-4 py-3" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email') <p id="email-error" class="mt-1.5 text-xs text-rose-700">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Kata sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full text-sm px-4 py-3">
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
            <label for="remember" class="flex items-center gap-2 text-slate-600">
                <input id="remember" type="checkbox" name="remember" class="rounded border-slate-300">
                Ingat saya
            </label>
            <a href="{{ route('password.request') }}" class="font-medium text-teal-700 underline-offset-4 hover:underline">Lupa kata sandi?</a>
        </div>
        <button type="submit" class="w-full rounded-xl bg-teal-700 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 active:scale-[0.99]">
            Masuk
        </button>
    </form>
</x-layouts.guest>

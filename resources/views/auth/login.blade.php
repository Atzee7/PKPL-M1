<x-guest-layout>
    <div class="mb-8">
        <span class="mb-3 inline-flex items-center gap-2 text-sm font-semibold text-slate-600">
            <span class="h-2 w-2 rounded-full bg-green-500"></span>
            Portal Petugas
        </span>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Selamat datang kembali</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Masuk untuk melanjutkan pengelolaan data dan pemeriksaan ternak.</p>
    </div>

    <x-auth-session-status class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="nama@contoh.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Kata sandi" />
                @if (Route::has('password.request'))
                    <a class="mb-2 text-xs font-semibold text-slate-600 underline underline-offset-2 hover:text-slate-900" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                @endif
            </div>
            <x-text-input id="password" type="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="flex w-fit cursor-pointer items-center gap-3 text-sm text-slate-600">
            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-slate-900 focus:ring-slate-500" name="remember">
            Ingat saya di perangkat ini
        </label>

        <x-primary-button class="w-full py-3.5">
            Masuk ke sistem
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </x-primary-button>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-6 text-center text-sm text-slate-500">
        Belum memiliki akun?
        <a href="{{ route('register') }}" class="font-semibold text-slate-900 underline underline-offset-2">Daftar sekarang</a>
    </div>
</x-guest-layout>

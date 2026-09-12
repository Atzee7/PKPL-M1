<x-guest-layout>
    <div class="mb-8">
        <span class="mb-3 inline-flex items-center gap-2 text-sm font-semibold text-slate-600"><span class="h-2 w-2 rounded-full bg-green-500"></span>Akun Petugas</span>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Buat akun baru</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Lengkapi data berikut untuk mulai menggunakan sistem RPH.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="name" value="Nama lengkap" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" placeholder="Nama petugas" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>
        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="nama@contoh.com" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="password" value="Kata sandi" />
                <x-text-input id="password" type="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" />
            </div>
            <div>
                <x-input-label for="password_confirmation" value="Ulangi kata sandi" />
                <x-text-input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ketik ulang" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" />
            </div>
        </div>
        <x-primary-button class="w-full py-3.5">Buat akun dan masuk</x-primary-button>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-6 text-center text-sm text-slate-500">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="font-semibold text-slate-900 underline underline-offset-2">Masuk di sini</a>
    </div>
</x-guest-layout>

<x-guest-layout>
    <div class="mb-8">
        <a href="{{ route('login') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-slate-900">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke halaman masuk
        </a>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Lupa kata sandi?</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Masukkan email akun Anda. Tautan untuk mengatur ulang kata sandi akan dikirimkan melalui email.</p>
    </div>

    <x-auth-session-status class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="email" value="Alamat email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" placeholder="nama@contoh.com" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <x-primary-button class="w-full py-3.5">Kirim tautan pemulihan</x-primary-button>
    </form>
</x-guest-layout>

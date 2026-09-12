<x-app-layout>
    <x-slot name="header"><h1 class="text-base font-semibold text-slate-900">Pengaturan Akun</h1><p class="hidden text-xs text-slate-500 sm:block">Profil dan keamanan</p></x-slot>

    <div class="mb-6"><p class="text-xs text-slate-400">Akun / Pengaturan</p><h2 class="mt-2 text-2xl font-bold text-slate-900">Pengaturan Akun</h2><p class="mt-1 text-sm text-slate-500">Kelola informasi profil dan kata sandi.</p></div>

    <div class="grid gap-5 xl:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-4 border-b border-slate-100 p-5">
                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-900 text-base font-bold text-white">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                <div class="min-w-0"><h3 class="truncate text-sm font-semibold text-slate-900">{{ $user->name }}</h3><p class="truncate text-xs text-slate-500">{{ $user->email }}</p></div>
            </div>
            <form action="{{ route('settings.update') }}" method="POST" class="space-y-5 p-5">@csrf
                <div><label for="name" class="form-label">Nama lengkap</label><input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-input" required>@error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="email" class="form-label">Alamat email</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-input" required>@error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div class="flex justify-end border-t border-slate-100 pt-5"><button type="submit" class="btn-primary">Simpan profil</button></div>
            </form>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 p-5"><h3 class="text-sm font-semibold text-slate-900">Ubah Kata Sandi</h3><p class="mt-1 text-xs text-slate-500">Gunakan minimal 8 karakter.</p></div>
            <form method="POST" action="{{ route('password.update') }}" class="space-y-5 p-5">@csrf @method('put')
                <div><label for="current_password" class="form-label">Kata sandi saat ini</label><input id="current_password" name="current_password" type="password" class="form-input" autocomplete="current-password">@if($errors->updatePassword->has('current_password'))<p class="mt-2 text-sm text-red-600">{{ $errors->updatePassword->first('current_password') }}</p>@endif</div>
                <div><label for="password" class="form-label">Kata sandi baru</label><input id="password" name="password" type="password" class="form-input" autocomplete="new-password">@if($errors->updatePassword->has('password'))<p class="mt-2 text-sm text-red-600">{{ $errors->updatePassword->first('password') }}</p>@endif</div>
                <div><label for="password_confirmation" class="form-label">Ulangi kata sandi baru</label><input id="password_confirmation" name="password_confirmation" type="password" class="form-input" autocomplete="new-password"></div>
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">@if(session('status') === 'password-updated')<span class="text-xs font-medium text-green-600">Kata sandi diperbarui.</span>@endif<button type="submit" class="btn-primary">Ubah kata sandi</button></div>
            </form>
        </section>
    </div>
</x-app-layout>

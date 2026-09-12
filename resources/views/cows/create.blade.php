<x-app-layout>
    <x-slot name="header">
        <h1 class="truncate text-lg font-extrabold text-slate-900 sm:text-xl">Registrasi Sapi</h1>
        <p class="hidden text-xs text-slate-500 sm:block">Tambahkan ternak baru ke dalam sistem</p>
    </x-slot>

    <div class="mb-6 flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('cows.index') }}" class="font-semibold hover:text-emerald-700">Data Sapi</a>
        <span>/</span><span class="text-slate-400">Registrasi baru</span>
    </div>

    <form action="{{ route('cows.store') }}" method="POST" enctype="multipart/form-data" x-data="{ preview: null, fileName: '' }">
        @csrf
        <div class="grid gap-6 lg:grid-cols-[1fr_360px]">
            <section class="panel p-5 sm:p-7">
                <div class="mb-7 flex items-center gap-3 border-b border-slate-100 pb-5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-900 text-sm font-bold text-white">1</span>
                    <div><h2 class="font-extrabold text-slate-900">Informasi ternak</h2><p class="text-xs text-slate-500">Isi identitas dasar sapi yang akan diregistrasi.</p></div>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="kode_sapi" class="form-label">Kode sapi <span class="text-rose-500">*</span></label>
                        <input id="kode_sapi" type="text" name="kode_sapi" value="{{ old('kode_sapi') }}" class="form-input @error('kode_sapi') border-rose-400 @enderror" placeholder="Contoh: SP-001" required autofocus>
                        <p class="mt-2 text-xs text-slate-400">Gunakan kode unik yang mudah dikenali.</p>
                        @error('kode_sapi')<p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="pemilik" class="form-label">Nama pemilik <span class="text-rose-500">*</span></label>
                        <input id="pemilik" type="text" name="pemilik" value="{{ old('pemilik') }}" class="form-input @error('pemilik') border-rose-400 @enderror" placeholder="Nama lengkap pemilik" required>
                        <p class="mt-2 text-xs text-slate-400">Sesuai identitas atau dokumen ternak.</p>
                        @error('pemilik')<p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mt-8 rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <div class="flex gap-3"><svg class="mt-0.5 h-5 w-5 shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9h.01M11 12h1v4h1m8-4a9 9 0 11-18 0 9 9 0 0118 0z"/></svg><div><p class="text-sm font-semibold text-slate-800">Status awal</p><p class="mt-1 text-xs leading-5 text-slate-500">Data baru berstatus “Belum diperiksa” sampai pemeriksaan pertama disimpan.</p></div></div>
                </div>
            </section>

            <aside class="panel p-5 sm:p-6">
                <div class="mb-5"><h2 class="font-extrabold text-slate-900">Foto sapi</h2><p class="mt-1 text-xs text-slate-500">Opsional, membantu identifikasi visual.</p></div>
                <label for="foto" class="group flex min-h-64 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border border-dashed border-slate-300 bg-slate-50 transition hover:border-slate-500">
                    <template x-if="preview"><img :src="preview" alt="Pratinjau foto sapi" class="h-64 w-full object-cover"></template>
                    <div x-show="!preview" class="p-6 text-center">
                        <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4-4 4 4 3-3 5 5M14 8h.01M4 5h16v14H4V5z"/></svg></span>
                        <p class="mt-4 text-sm font-bold text-slate-700">Pilih foto dari perangkat</p><p class="mt-1 text-xs leading-5 text-slate-400">JPG, PNG, atau GIF · Maks. 2 MB</p>
                    </div>
                </label>
                <input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/gif" class="sr-only" @change="const file = $event.target.files[0]; fileName = file ? file.name : ''; if (preview) URL.revokeObjectURL(preview); preview = file ? URL.createObjectURL(file) : null">
                <p x-show="fileName" x-text="fileName" class="mt-3 truncate text-center text-xs font-medium text-slate-600"></p>
                @error('foto')<p class="mt-2 text-center text-sm font-medium text-rose-600">{{ $message }}</p>@enderror
            </aside>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <a href="{{ route('cows.index') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Simpan data sapi</button>
        </div>
    </form>
</x-app-layout>

<x-app-layout>
    <x-slot name="header"><h1 class="text-base font-semibold text-slate-900">Edit Data Sapi</h1><p class="hidden text-xs text-slate-500 sm:block">{{ $cow->kode_sapi }}</p></x-slot>

    <div class="mb-6"><a href="{{ route('cows.show', $cow) }}" class="text-xs font-medium text-slate-400 hover:text-slate-700">Detail Sapi /</a><h2 class="mt-2 text-2xl font-bold text-slate-900">Edit {{ $cow->kode_sapi }}</h2><p class="mt-1 text-sm text-slate-500">Perbarui identitas atau foto sapi.</p></div>

    <form action="{{ route('cows.update', $cow) }}" method="POST" enctype="multipart/form-data" class="max-w-3xl rounded-xl border border-slate-200 bg-white shadow-sm">@csrf @method('PUT')
        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
            <div><label for="kode_sapi" class="form-label">Kode sapi</label><input id="kode_sapi" type="text" name="kode_sapi" value="{{ old('kode_sapi', $cow->kode_sapi) }}" class="form-input" required>@error('kode_sapi')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div><label for="pemilik" class="form-label">Nama pemilik</label><input id="pemilik" type="text" name="pemilik" value="{{ old('pemilik', $cow->pemilik) }}" class="form-input" required>@error('pemilik')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
            <div class="sm:col-span-2">
                <label for="foto" class="form-label">Foto sapi</label>
                <div class="flex flex-col gap-4 rounded-lg border border-slate-200 p-4 sm:flex-row sm:items-center">
                    <div class="h-24 w-32 shrink-0 overflow-hidden rounded-lg bg-slate-100">@if($cow->foto_url)<img src="{{ $cow->foto_url }}" alt="Foto {{ $cow->kode_sapi }}" class="h-full w-full object-cover">@else<div class="flex h-full items-center justify-center text-xs text-slate-400">Tanpa foto</div>@endif</div>
                    <div class="min-w-0 flex-1"><input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/gif" class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-slate-700 hover:file:bg-slate-200"><p class="mt-2 text-xs text-slate-400">Kosongkan jika foto tidak diubah. Maksimal 2 MB.</p></div>
                </div>
                @error('foto')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4 sm:flex-row sm:justify-end"><a href="{{ route('cows.show', $cow) }}" class="btn-secondary">Batal</a><button type="submit" class="btn-primary">Simpan perubahan</button></div>
    </form>
</x-app-layout>

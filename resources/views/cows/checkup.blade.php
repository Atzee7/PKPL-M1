<x-app-layout>
    <x-slot name="header">
        <h1 class="truncate text-lg font-extrabold text-slate-900 sm:text-xl">Pemeriksaan Kesehatan</h1>
        <p class="hidden text-xs text-slate-500 sm:block">Catat hasil pemeriksaan PMK ternak</p>
    </x-slot>

    <form action="{{ route('cows.checkup.store') }}" method="POST" x-data="{ status: @js(old('status_pmk', '')) }">
        @csrf
        <div class="grid gap-6 lg:grid-cols-[1fr_320px]">
            <section class="panel p-5 sm:p-7">
                <div class="mb-7 flex items-center justify-between gap-4 border-b border-slate-100 pb-5">
                    <div><h2 class="font-extrabold text-slate-900">Form pemeriksaan</h2><p class="mt-1 text-xs text-slate-500">Kolom bertanda bintang wajib diisi.</p></div>
                    <span class="hidden rounded-md bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600 sm:inline-flex">{{ now()->translatedFormat('d M Y') }}</span>
                </div>

                <div>
                    <label for="cow_id" class="form-label">Pilih sapi <span class="text-rose-500">*</span></label>
                    <select id="cow_id" name="cow_id" class="form-input @error('cow_id') border-rose-400 @enderror" required>
                        <option value="">Pilih ternak yang akan diperiksa</option>
                        @foreach($cows as $cow)
                            <option value="{{ $cow->id }}" @selected(old('cow_id') == $cow->id)>{{ $cow->kode_sapi }} — {{ $cow->pemilik }}</option>
                        @endforeach
                    </select>
                    @error('cow_id')<p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>@enderror
                </div>

                <fieldset class="mt-7">
                    <legend class="form-label">Hasil pemeriksaan PMK <span class="text-rose-500">*</span></legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="relative flex cursor-pointer items-center gap-4 rounded-lg border p-4 transition" :class="status === 'sehat' ? 'border-green-400 bg-green-50 ring-2 ring-green-100' : 'border-slate-200 hover:border-slate-400'">
                            <input type="radio" name="status_pmk" value="sehat" x-model="status" class="text-emerald-600 focus:ring-emerald-500" required>
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-100 text-green-700"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></span>
                            <span><span class="block text-sm font-extrabold text-slate-800">Sehat</span><span class="block text-xs text-slate-500">Tidak ditemukan indikasi PMK</span></span>
                        </label>
                        <label class="relative flex cursor-pointer items-center gap-4 rounded-lg border p-4 transition" :class="status === 'suspect' ? 'border-red-400 bg-red-50 ring-2 ring-red-100' : 'border-slate-200 hover:border-slate-400'">
                            <input type="radio" name="status_pmk" value="suspect" x-model="status" class="text-rose-600 focus:ring-rose-500">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-100 text-red-700"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v4m0 4h.01M10.3 4.3L2.8 17.5A1.7 1.7 0 004.3 20h15.4a1.7 1.7 0 001.5-2.5L13.7 4.3a2 2 0 00-3.4 0z"/></svg></span>
                            <span><span class="block text-sm font-extrabold text-slate-800">Suspect PMK</span><span class="block text-xs text-slate-500">Ditemukan satu atau lebih gejala</span></span>
                        </label>
                    </div>
                    @error('status_pmk')<p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>@enderror
                </fieldset>

                <div x-cloak x-show="status === 'suspect'" x-transition class="mt-7 rounded-lg border border-red-200 bg-red-50/50 p-5">
                    <div class="mb-4"><h3 class="text-sm font-extrabold text-slate-800">Gejala yang ditemukan</h3><p class="mt-1 text-xs text-slate-500">Pilih semua gejala yang teramati.</p></div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach(['Demam', 'Lepuh Mulut', 'Air liur berlebihan', 'Pincang'] as $gejala)
                            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-white bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-rose-200">
                                <input type="checkbox" name="gejala[]" value="{{ $gejala }}" @checked(in_array($gejala, old('gejala', []))) class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">{{ $gejala }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                    <a href="{{ route('dashboard') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan hasil pemeriksaan</button>
                </div>
            </section>

            <aside class="space-y-4">
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-slate-900">Urutan pemeriksaan</h3>
                    <ol class="mt-4 space-y-4 text-sm text-slate-600">
                        <li class="flex gap-3"><span class="font-semibold text-slate-400">01</span><span>Pilih sapi berdasarkan kode dan pemilik.</span></li>
                        <li class="flex gap-3"><span class="font-semibold text-slate-400">02</span><span>Tentukan hasil pemeriksaan fisik.</span></li>
                        <li class="flex gap-3"><span class="font-semibold text-slate-400">03</span><span>Jika suspect, tandai gejala yang ada.</span></li>
                    </ol>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm font-semibold text-slate-900">Catatan</p><p class="mt-2 text-xs leading-5 text-slate-500">Hasil tersimpan akan langsung memperbarui status sapi pada dashboard dan laporan.</p></div>
            </aside>
        </div>
    </form>
</x-app-layout>

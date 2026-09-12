<x-app-layout>
    <x-slot name="header"><h1 class="text-base font-semibold text-slate-900">Detail Sapi</h1><p class="hidden text-xs text-slate-500 sm:block">{{ $cow->kode_sapi }}</p></x-slot>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div><a href="{{ route('cows.index') }}" class="text-xs font-medium text-slate-400 hover:text-slate-700">Data Sapi /</a><h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $cow->kode_sapi }}</h2><p class="mt-1 text-sm text-slate-500">Terdaftar {{ $cow->created_at->translatedFormat('d F Y, H:i') }}</p></div>
        <div class="flex gap-2"><a href="{{ route('cows.index') }}" class="btn-secondary">Kembali</a><a href="{{ route('cows.edit', $cow) }}" class="btn-primary"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16.5 3.5a2.1 2.1 0 013 3L8 18l-4 1 1-4L16.5 3.5z"/></svg>Edit data</a></div>
    </div>

    <div class="grid gap-5 lg:grid-cols-[320px_1fr]">
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="aspect-[4/3] bg-slate-100">
                @if($cow->foto_url)<img src="{{ $cow->foto_url }}" alt="Foto {{ $cow->kode_sapi }}" class="h-full w-full object-cover">@else<div class="flex h-full items-center justify-center text-sm text-slate-400">Belum ada foto</div>@endif
            </div>
            <div class="divide-y divide-slate-100">
                <div class="flex items-center justify-between px-5 py-4"><span class="text-sm text-slate-500">Kode sapi</span><span class="text-sm font-semibold text-slate-900">{{ $cow->kode_sapi }}</span></div>
                <div class="flex items-center justify-between px-5 py-4"><span class="text-sm text-slate-500">Pemilik</span><span class="text-sm font-semibold text-slate-900">{{ $cow->pemilik }}</span></div>
                <div class="flex items-center justify-between px-5 py-4"><span class="text-sm text-slate-500">Status</span>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $cow->status_pmk === 'sehat' ? 'bg-green-50 text-green-700' : ($cow->status_pmk === 'suspect' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}"><span class="h-1.5 w-1.5 rounded-full {{ $cow->status_pmk === 'sehat' ? 'bg-green-500' : ($cow->status_pmk === 'suspect' ? 'bg-red-500' : 'bg-amber-500') }}"></span>{{ $cow->status_pmk === 'belum_diperiksa' ? 'Belum diperiksa' : ucfirst($cow->status_pmk) }}</span>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 p-5"><div><h3 class="text-sm font-semibold text-slate-900">Riwayat Pemeriksaan</h3><p class="mt-1 text-xs text-slate-500">{{ $cow->checkups->count() }} catatan pemeriksaan</p></div><a href="{{ route('cows.checkup') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">Tambah pemeriksaan →</a></div>
            <div class="divide-y divide-slate-100">
                @forelse($cow->checkups as $checkup)
                    <div class="grid gap-3 p-5 sm:grid-cols-[150px_130px_1fr] sm:items-center">
                        <div><p class="text-sm font-medium text-slate-800">{{ $checkup->created_at->translatedFormat('d M Y') }}</p><p class="text-xs text-slate-400">{{ $checkup->created_at->format('H:i') }}</p></div>
                        <span class="w-fit rounded-full px-2.5 py-1 text-xs font-semibold {{ $checkup->status_pmk === 'sehat' ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">{{ ucfirst($checkup->status_pmk) }}</span>
                        <p class="text-sm text-slate-500">{{ $checkup->gejala ? implode(', ', (array) $checkup->gejala) : 'Tidak ada gejala' }}</p>
                    </div>
                @empty
                    <div class="px-5 py-16 text-center"><p class="text-sm text-slate-400">Belum ada riwayat pemeriksaan.</p><a href="{{ route('cows.checkup') }}" class="mt-3 inline-flex text-sm font-semibold text-slate-700">Mulai pemeriksaan →</a></div>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>

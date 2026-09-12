<x-app-layout>
    <x-slot name="header">
        <h1 class="truncate text-base font-semibold text-slate-900">Dashboard</h1>
        <p class="hidden text-xs text-slate-500 sm:block">Ringkasan data RPH</p>
    </x-slot>

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs text-slate-400">Halaman / Dashboard</p>
            <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Dashboard</h2>
            <p class="mt-1 text-sm text-slate-500">Status ternak dan aktivitas pemeriksaan terbaru.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('cows.checkup') }}" class="btn-secondary">Pemeriksaan</a>
            <a href="{{ route('cows.create') }}" class="btn-primary"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Registrasi sapi</a>
        </div>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['Total Sapi', $totalSapi, 'Seluruh data terdaftar', 'M4 5h16v14H4V5zm4 4h8m-8 4h8', 'text-slate-900'],
            ['Sehat', $sapiSehat, $persentaseSehat.'% dari total sapi', 'M5 13l4 4L19 7', 'text-green-600'],
            ['Suspect PMK', $sapiSuspect, $sapiSuspect > 0 ? 'Perlu ditindaklanjuti' : 'Tidak ada kasus aktif', 'M12 9v4m0 4h.01M4 20h16L12 4 4 20z', 'text-red-600'],
            ['Belum Diperiksa', $sapiBelumDiperiksa, 'Menunggu pemeriksaan', 'M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z', 'text-amber-600']
        ] as [$label, $value, $caption, $icon, $valueColor])
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-start justify-between p-4">
                    <div><p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-1 text-2xl font-bold {{ $valueColor }}">{{ $value }}</p></div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-slate-900 text-white shadow-md"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $icon }}"/></svg></span>
                </div>
                <div class="border-t border-slate-100 px-4 py-3 text-xs text-slate-500">{{ $caption }}</div>
            </div>
        @endforeach
    </section>

    <section class="mt-5 grid gap-5 xl:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-6"><h3 class="text-sm font-semibold text-slate-900">Distribusi Status PMK</h3><p class="mt-1 text-xs text-slate-500">Perbandingan status seluruh ternak</p></div>
            @php
                $statusRows = [
                    ['Sehat', $sapiSehat, 'bg-green-500', 'text-green-600'],
                    ['Suspect PMK', $sapiSuspect, 'bg-red-500', 'text-red-600'],
                    ['Belum diperiksa', $sapiBelumDiperiksa, 'bg-amber-400', 'text-amber-600'],
                ];
            @endphp
            <div class="space-y-5">
                @foreach($statusRows as [$label, $value, $barColor, $textColor])
                    @php $percentage = $totalSapi > 0 ? round(($value / $totalSapi) * 100) : 0; @endphp
                    <div>
                        <div class="mb-2 flex items-center justify-between text-xs"><span class="font-medium text-slate-600">{{ $label }}</span><span class="font-semibold {{ $textColor }}">{{ $value }} sapi · {{ $percentage }}%</span></div>
                        <div class="h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full {{ $barColor }}" style="width: {{ $percentage }}%"></div></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-7 border-t border-slate-100 pt-4 text-xs text-slate-400">Diperbarui {{ now()->format('H:i') }}</div>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 p-5"><h3 class="text-sm font-semibold text-slate-900">Pemeriksaan Terbaru</h3><p class="mt-1 text-xs text-slate-500">Enam pemeriksaan terakhir</p></div>
            <div class="divide-y divide-slate-100">
                @forelse($recentCheckups as $checkup)
                    <a href="{{ route('cows.show', $checkup->cow) }}" class="flex items-center gap-3 px-5 py-3.5 hover:bg-slate-50">
                        <span class="h-2 w-2 rounded-full {{ $checkup->status_pmk === 'sehat' ? 'bg-green-500' : 'bg-red-500' }}"></span>
                        <div class="min-w-0 flex-1"><p class="truncate text-sm font-medium text-slate-800">{{ $checkup->cow->kode_sapi }}</p><p class="text-xs text-slate-400">{{ $checkup->created_at->translatedFormat('d M Y, H:i') }}</p></div>
                        <span class="text-xs font-semibold {{ $checkup->status_pmk === 'sehat' ? 'text-green-600' : 'text-red-600' }}">{{ ucfirst($checkup->status_pmk) }}</span>
                    </a>
                @empty
                    <div class="px-5 py-14 text-center text-sm text-slate-400">Belum ada riwayat pemeriksaan.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mt-5 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 p-5"><div><h3 class="text-sm font-semibold text-slate-900">Sapi Terbaru</h3><p class="mt-1 text-xs text-slate-500">Lima data terakhir yang diregistrasi</p></div><a href="{{ route('cows.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">Lihat semua →</a></div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wider text-slate-400"><tr><th class="px-5 py-3">Kode</th><th class="px-5 py-3">Pemilik</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Tanggal masuk</th><th class="px-5 py-3"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentCows as $cow)
                        <tr class="hover:bg-slate-50"><td class="px-5 py-3.5 font-semibold text-slate-900">{{ $cow->kode_sapi }}</td><td class="px-5 py-3.5 text-slate-600">{{ $cow->pemilik }}</td><td class="px-5 py-3.5"><span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $cow->status_pmk === 'sehat' ? 'bg-green-50 text-green-700' : ($cow->status_pmk === 'suspect' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ $cow->status_pmk === 'belum_diperiksa' ? 'Belum diperiksa' : ucfirst($cow->status_pmk) }}</span></td><td class="px-5 py-3.5 text-slate-500">{{ $cow->created_at->translatedFormat('d M Y') }}</td><td class="px-5 py-3.5 text-right"><a href="{{ route('cows.show', $cow) }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">Detail</a></td></tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-400">Belum ada data sapi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-app-layout>

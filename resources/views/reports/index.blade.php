<x-app-layout>
    <x-slot name="header"><h1 class="text-base font-semibold text-slate-900">Laporan</h1><p class="hidden text-xs text-slate-500 sm:block">Rekap data mingguan</p></x-slot>

    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div><p class="text-xs text-slate-400">Laporan / Mingguan</p><h2 class="mt-2 text-2xl font-bold text-slate-900">Laporan Mingguan</h2><p class="mt-1 text-sm text-slate-500">{{ $startOfWeek->translatedFormat('d M') }}–{{ $endOfWeek->translatedFormat('d M Y') }}</p></div>
        <a href="{{ route('reports.download') }}" class="btn-primary"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v12m0 0l-4-4m4 4l4-4M5 20h14"/></svg>Unduh PDF</a>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([['Total sapi', $total, 'text-slate-900'], ['Sehat', $sehat, 'text-green-600'], ['Suspect PMK', $suspect, 'text-red-600'], ['Belum diperiksa', $belumDiperiksa, 'text-amber-600']] as [$label, $value, $color])
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-2 text-3xl font-bold {{ $color }}">{{ $value }}</p></div>
        @endforeach
    </section>

    <section class="mt-5 rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-5"><h3 class="text-sm font-semibold text-slate-900">Komposisi Status</h3><p class="mt-1 text-xs text-slate-500">Data sapi yang masuk pada periode laporan</p></div>
        <div class="grid gap-7 p-5 md:grid-cols-[220px_1fr] md:p-7">
            <div class="flex items-center justify-center"><div class="flex h-40 w-40 items-center justify-center rounded-full" style="background: conic-gradient(#22c55e {{ $total ? ($sehat/$total)*100 : 0 }}%, #ef4444 0 {{ $total ? (($sehat+$suspect)/$total)*100 : 0 }}%, #f59e0b 0)"><div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white"><span class="text-3xl font-bold text-slate-900">{{ $total }}</span><span class="text-xs text-slate-400">total</span></div></div></div>
            <div class="space-y-5 self-center">
                @foreach([['Sehat', $sehat, 'bg-green-500'], ['Suspect PMK', $suspect, 'bg-red-500'], ['Belum diperiksa', $belumDiperiksa, 'bg-amber-500']] as [$label, $value, $dot])
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4"><span class="flex items-center gap-2 text-sm text-slate-600"><span class="h-2.5 w-2.5 rounded-full {{ $dot }}"></span>{{ $label }}</span><span class="text-sm font-semibold text-slate-900">{{ $value }} sapi</span></div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>

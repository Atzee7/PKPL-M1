<x-app-layout>
    <x-slot name="header">
        <h1 class="truncate text-lg font-extrabold text-slate-900 sm:text-xl">Data Sapi</h1>
        <p class="hidden text-xs text-slate-500 sm:block">Kelola seluruh ternak yang terdaftar</p>
    </x-slot>

    <div x-data="{ query: '', status: '' }">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-slate-500">Menampilkan <span class="font-bold text-slate-800">{{ $cows->count() }}</span> ternak terdaftar.</p>
            </div>
            <a href="{{ route('cows.create') }}" class="btn-primary w-full sm:w-auto">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Registrasi sapi
            </a>
        </div>

        <section class="panel overflow-hidden">
            <div class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-[1fr_210px] sm:p-5">
                <label class="relative block">
                    <span class="sr-only">Cari data sapi</span>
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/></svg>
                    <input x-model="query" type="search" class="form-input pl-11" placeholder="Cari kode sapi atau nama pemilik...">
                </label>
                <label>
                    <span class="sr-only">Filter status PMK</span>
                    <select x-model="status" class="form-input">
                        <option value="">Semua status</option>
                        <option value="belum_diperiksa">Belum diperiksa</option>
                        <option value="sehat">Sehat</option>
                        <option value="suspect">Suspect PMK</option>
                    </select>
                </label>
            </div>

            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[780px] text-left text-sm">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Sapi</th>
                            <th class="px-6 py-4">Pemilik</th>
                            <th class="px-6 py-4">Status PMK</th>
                            <th class="px-6 py-4">Tanggal masuk</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($cows as $cow)
                            <tr
                                x-show="@js(strtolower($cow->kode_sapi . ' ' . $cow->pemilik)).includes(query.toLowerCase()) && (status === '' || status === @js($cow->status_pmk))"
                                class="transition hover:bg-slate-50/80"
                            >
                                <td class="px-6 py-4">
                                    <a href="{{ route('cows.show', $cow) }}" class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xs font-extrabold text-emerald-700">{{ strtoupper(substr($cow->kode_sapi, 0, 2)) }}</span>
                                        <span><span class="block font-extrabold text-slate-800">{{ $cow->kode_sapi }}</span><span class="block text-xs text-slate-400">ID #{{ $cow->id }}</span></span>
                                    </a>
                                </td>
                                <td class="px-6 py-4 font-medium text-slate-600">{{ $cow->pemilik }}</td>
                                <td class="px-6 py-4">
                                    @if($cow->status_pmk === 'sehat')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Sehat</span>
                                    @elseif($cow->status_pmk === 'suspect')
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700"><span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>Suspect</span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700"><span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>Belum diperiksa</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-500">{{ $cow->created_at->translatedFormat('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('cows.show', $cow) }}" class="rounded-lg border border-slate-200 p-2 text-slate-500 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700" title="Lihat detail"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12zM12 15a3 3 0 100-6 3 3 0 000 6z"/></svg></a>
                                        <a href="{{ route('cows.edit', $cow) }}" class="rounded-lg border border-slate-200 p-2 text-slate-500 transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700" title="Edit data"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L8 18l-4 1 1-4L16.5 3.5z"/></svg></a>
                                        <form action="{{ route('cows.destroy', $cow) }}" method="POST" onsubmit="return confirm('Hapus data {{ $cow->kode_sapi }}? Riwayat pemeriksaannya juga akan terhapus.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-slate-200 p-2 text-slate-500 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700" title="Hapus data"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M9 7V4h6v3m-9 0l1 13h10l1-13M10 11v5m4-5v5"/></svg></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-16 text-center"><p class="font-semibold text-slate-500">Belum ada data sapi.</p><a href="{{ route('cows.create') }}" class="mt-2 inline-flex text-sm font-bold text-emerald-700">Registrasi sapi pertama →</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 md:hidden">
                @forelse($cows as $cow)
                    <article x-show="@js(strtolower($cow->kode_sapi . ' ' . $cow->pemilik)).includes(query.toLowerCase()) && (status === '' || status === @js($cow->status_pmk))" class="p-5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xs font-extrabold text-emerald-700">{{ strtoupper(substr($cow->kode_sapi, 0, 2)) }}</span>
                            <div class="min-w-0 flex-1"><a href="{{ route('cows.show', $cow) }}" class="font-extrabold text-slate-900">{{ $cow->kode_sapi }}</a><p class="truncate text-sm text-slate-500">{{ $cow->pemilik }}</p></div>
                            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $cow->status_pmk === 'sehat' ? 'bg-emerald-50 text-emerald-700' : ($cow->status_pmk === 'suspect' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">{{ $cow->status_pmk === 'belum_diperiksa' ? 'Belum diperiksa' : ucfirst($cow->status_pmk) }}</span>
                        </div>
                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4"><span class="text-xs font-medium text-slate-400">{{ $cow->created_at->translatedFormat('d M Y') }}</span><div class="flex gap-2"><a href="{{ route('cows.show', $cow) }}" class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-slate-600">Detail</a><a href="{{ route('cows.edit', $cow) }}" class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700">Edit</a></div></div>
                    </article>
                @empty
                    <div class="px-5 py-16 text-center text-sm text-slate-500">Belum ada data sapi.</div>
                @endforelse
            </div>
        </section>
    </div>
</x-app-layout>

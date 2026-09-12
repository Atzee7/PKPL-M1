<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'RPH Malang') }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-perumda-tunas.jpeg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen bg-[#f7f7f8] lg:flex">
        <div x-cloak x-show="sidebarOpen" class="fixed inset-0 z-40 bg-black/25 lg:hidden" @click="sidebarOpen = false"></div>

        <aside class="fixed inset-y-0 left-0 z-50 flex w-60 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <div class="flex h-16 items-center justify-between border-b border-slate-100 px-5">
                <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5">
                    <x-application-logo class="h-10 w-10 shrink-0" />
                    <span class="min-w-0 leading-tight">
                        <span class="block truncate text-sm font-bold tracking-tight text-slate-900">RPH Malang</span>
                        <span class="block truncate text-[10px] font-medium text-slate-500">Perumda Tunas</span>
                    </span>
                </a>
                <button class="p-1 text-slate-500 lg:hidden" @click="sidebarOpen = false" aria-label="Tutup menu"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-5">
                <p class="mb-2 px-2.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Menu</p>
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 0h6v6h-6v-6z"/></svg>Dashboard
                    </a>
                    <a href="{{ route('cows.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('cows.index', 'cows.create', 'cows.show', 'cows.edit') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 4h14v16H5V4zm3 4h8m-8 4h8m-8 4h5"/></svg>Data Sapi
                    </a>
                    <a href="{{ route('cows.checkup') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('cows.checkup*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3h6v4H9V3zM6 5H5a2 2 0 00-2 2v12h18V7a2 2 0 00-2-2h-1M8 13h8m-4-4v8"/></svg>Pemeriksaan
                    </a>
                    <a href="{{ route('reports.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('reports.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 20V9m5 11V4m5 16v-7m5 7V7"/></svg>Laporan
                    </a>
                </div>

                <p class="mb-2 mt-7 px-2.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Akun</p>
                <a href="{{ route('settings.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('settings.*', 'profile.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15a4 4 0 100-8 4 4 0 000 8zm7 6a7 7 0 00-14 0"/></svg>Pengaturan Akun
                </a>
            </nav>

            <div class="border-t border-slate-200 p-3">
                <div class="mb-2 flex items-center gap-3 px-2 py-2">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-700">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    <div class="min-w-0"><p class="truncate text-xs font-semibold text-slate-900">{{ Auth::user()->name }}</p><p class="truncate text-[11px] text-slate-400">{{ Auth::user()->email }}</p></div>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 8l4 4-4 4m4-4H9M12 4H5v16h7"/></svg>Keluar</button>
                </form>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="flex h-16 items-center border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
                <button class="mr-3 rounded-lg border border-slate-200 p-2 text-slate-600 lg:hidden" @click="sidebarOpen = true" aria-label="Buka menu"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button>
                <div class="min-w-0 flex-1">{{ $header ?? '' }}</div>
                <div class="hidden items-center gap-2 text-xs text-slate-500 sm:flex"><span class="h-2 w-2 rounded-full bg-green-500"></span>Sistem aktif</div>
            </header>

            <main class="p-4 sm:p-6 lg:p-8">
                @if(session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" class="mb-5 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800"><svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg><span class="flex-1 font-medium">{{ session('success') }}</span><button @click="show=false">&times;</button></div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>

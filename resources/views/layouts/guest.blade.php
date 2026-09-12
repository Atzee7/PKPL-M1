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
<body class="font-sans antialiased">
    <main class="grid min-h-screen bg-white lg:grid-cols-[420px_1fr]">
        <aside class="hidden border-r border-slate-200 bg-[#fafafa] p-10 lg:flex lg:flex-col lg:justify-between">
            <a href="/" class="flex items-center gap-3">
                <x-application-logo class="h-14 w-14 shrink-0" />
                <span><span class="block text-sm font-bold text-slate-900">RPH Malang</span><span class="block text-xs text-slate-500">Perumda Tunas Malang</span></span>
            </a>
            <div>
                <p class="text-2xl font-semibold leading-9 text-slate-900">Pengelolaan data ternak dan pemeriksaan PMK.</p>
                <p class="mt-4 text-sm leading-6 text-slate-500">Rumah Potong Hewan Kota Malang</p>
            </div>
            <p class="text-xs text-slate-400">Sistem internal petugas</p>
        </aside>

        <section class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-10">
            <div class="w-full max-w-md">
                <a href="/" class="mb-10 flex items-center gap-2.5 lg:hidden">
                    <x-application-logo class="h-11 w-11 shrink-0" />
                    <span><span class="block text-sm font-bold text-slate-900">RPH Malang</span><span class="block text-[11px] text-slate-500">Perumda Tunas Malang</span></span>
                </a>
                {{ $slot }}
            </div>
        </section>
    </main>
</body>
</html>

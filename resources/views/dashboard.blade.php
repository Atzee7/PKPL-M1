<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800 leading-tight">
            Dashboard
        </h2>
        <p class="text-sm text-gray-500 mt-1">Dashboard di RPH</p>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow p-6 flex items-center space-x-4">
            <div class="bg-green-100 p-4 rounded-full">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Total Sapi Hari Ini</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $totalSapi }}</h2>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6 flex items-center space-x-4">
            <div class="bg-blue-100 p-4 rounded-full">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Sehat</p>
                <h2 class="text-2xl font-bold text-blue-700">{{ $sapiSehat }}</h2>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6 flex items-center space-x-4">
            <div class="bg-red-100 p-4 rounded-full">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12A9 9 0 113 12a9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Suspect PMK</p>
                <h2 class="text-2xl font-bold text-red-700">{{ $sapiSuspect }}</h2>
            </div>
        </div>
    </div>
</x-app-layout>

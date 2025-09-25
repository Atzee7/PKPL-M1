<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-900 leading-tight">
            Manajemen Alur
        </h2>
         <p class="text-sm text-gray-500 mt-1">manajemen alur di RPH </p>
    </x-slot>

    <!-- Card utama -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-semibold mb-4">Alur Sapi di RPH</h3>

        @forelse($cows as $cow)
            <div class="p-4 mb-3 rounded-lg border flex justify-between items-center 
                @if($cow->status_pmk === 'sehat') border-green-300 bg-green-50 
                @else border-red-300 bg-red-50 @endif">

                <div>
                    <span class="font-semibold 
                        @if($cow->status_pmk === 'sehat') text-green-700 
                        @else text-red-700 @endif">
                        {{ strtoupper($cow->kode_sapi) }}
                    </span> 
                    - 
                    @if($cow->status_pmk === 'sehat')
                        <span class="text-green-700 font-semibold">Sehat</span> 
                        <span class="mx-2">→</span> 
                        <span class="font-semibold text-gray-800">Pemotongan</span>
                    @else
                        <span class="text-red-700 font-semibold">Suspect</span> 
                        <span class="mx-2">→</span> 
                        <span class="font-semibold text-red-700">Isolasi</span>
                    @endif
                </div>

                <!-- Ikon status -->
                <div>
                    @if($cow->status_pmk === 'sehat')
                        ✅
                    @else
                        ⚠️
                    @endif
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-sm">Belum ada data sapi.</p>
        @endforelse
    </div>
</x-app-layout>

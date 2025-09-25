<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800 leading-tight">
            Pemeriksaan Kesehatan
        </h2>
        <p class="text-sm text-gray-500 mt-1">pemeriksaan kesehatan sapi di RPH</p>
    </x-slot>

    <div class="bg-white shadow-lg rounded-xl p-6 max-w-2xl mx-auto">
        <form action="{{ route('cows.checkup.store') }}" method="POST">
            @csrf

            <!-- Pilih Sapi -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Pilih Sapi</label>
                <select name="cow_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200" required>
                    <option value="">-- Pilih Sapi --</option>
                    @foreach($cows as $cow)
                        <option value="{{ $cow->id }}">{{ $cow->kode_sapi }} - {{ $cow->pemilik }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status PMK -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Status PMK</label>
                <div class="flex items-center gap-6">
                    <label class="flex items-center">
                        <input type="radio" name="status_pmk" value="sehat" class="mr-2" required onclick="toggleGejala(false)">
                        <span>Sehat</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" name="status_pmk" value="suspect" class="mr-2" onclick="toggleGejala(true)">
                        <span>Suspect</span>
                    </label>
                </div>
            </div>

            <!-- Gejala -->
            <div id="gejala-container" class="mb-4 hidden">
                <label class="block text-gray-700 font-medium mb-2">Gejala</label>
                <div class="grid grid-cols-2 gap-2">
                    <label><input type="checkbox" name="gejala[]" value="Demam"> Demam</label>
                    <label><input type="checkbox" name="gejala[]" value="Lepuh Mulut"> Lepuh Mulut</label>
                    <label><input type="checkbox" name="gejala[]" value="Air liur berlebihan"> Air liur berlebihan</label>
                    <label><input type="checkbox" name="gejala[]" value="Pincang"> Pincang</label>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end">
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Simpan Pemeriksaan
                </button>
            </div>
        </form>
    </div>

    <!-- Script untuk toggle gejala -->
    <script>
        function toggleGejala(show) {
            const container = document.getElementById('gejala-container');
            if (show) {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
                // Uncheck semua checkbox gejala kalau pilih "Sehat"
                container.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
            }
        }
    </script>
</x-app-layout>

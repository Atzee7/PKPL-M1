<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800 leading-tight">
            Detail Sapi - {{ $cow->kode_sapi }}
        </h2>
    </x-slot>

    <div class="grid md:grid-cols-2 gap-6 mb-6">
        <!-- Informasi Sapi -->
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4">Informasi Sapi</h3>
            <div class="space-y-3">
                <p><strong>Kode Sapi:</strong> {{ $cow->kode_sapi }}</p>
                <p><strong>Pemilik:</strong> {{ $cow->pemilik }}</p>
                <p><strong>Status PMK:</strong> 
                    @switch($cow->status_pmk)
                        @case('sehat')
                            <span class="px-3 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">Sehat</span>
                            @break
                        @case('suspect')
                            <span class="px-3 py-1 text-xs font-medium text-red-800 bg-red-100 rounded-full">Suspect</span>
                            @break
                        @default
                            <span class="px-3 py-1 text-xs font-medium text-gray-800 bg-gray-100 rounded-full">Belum Diperiksa</span>
                    @endswitch
                </p>
                <p><strong>Terdaftar:</strong> {{ $cow->created_at->format('d-m-Y H:i') }}</p>
            </div>

            <!-- Tombol Aksi -->
        </div>

        <!-- Foto Sapi -->
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h3 class="text-lg font-semibold mb-4">Foto Sapi</h3>
            <div class="flex justify-center">
                <img src="{{ asset('storage/' . $cow->foto) }}" alt="Foto {{ $cow->kode_sapi }}" 
                     class="w-full max-w-sm h-64 object-cover rounded-lg border border-gray-300 cursor-pointer"
                     onclick="showPhotoModal('{{ $cow->foto_url }}', '{{ $cow->kode_sapi }}')">
            </div>
        </div>
    </div>

    <!-- Riwayat Pemeriksaan -->
    <div class="bg-white shadow-lg rounded-xl p-6">
        <h3 class="text-lg font-semibold mb-4">Riwayat Pemeriksaan</h3>

        @forelse($cow->checkups as $checkup)
            <div class="mb-4 border-b pb-3 last:border-b-0">
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <p><strong>Tanggal:</strong> {{ $checkup->created_at->format('d-m-Y H:i') }}</p>
                    </div>
                    <div>
                        <p><strong>Status:</strong> 
                            @if($checkup->status_pmk === 'sehat')
                                <span class="px-3 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">Sehat</span>
                            @else
                                <span class="px-3 py-1 text-xs font-medium text-red-800 bg-red-100 rounded-full">Suspect</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        @if($checkup->gejala)
                            <p><strong>Gejala:</strong> 
                                @php
                                    $gejala = is_array($checkup->gejala) ? $checkup->gejala : json_decode($checkup->gejala, true);
                                @endphp
                                {{ $gejala ? implode(', ', $gejala) : '-' }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-8">
                <div class="text-gray-400 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <p class="text-gray-500 mb-4">Belum ada pemeriksaan untuk sapi ini.</p>
                <a href="{{ route('cows.checkup') }}" 
                   class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    Buat Pemeriksaan
                </a>
            </div>
        @endforelse
    </div>

    <!-- Modal untuk foto -->
    <div id="photoModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg p-4 max-w-2xl max-h-full overflow-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 id="modalTitle" class="text-lg font-semibold"></h3>
                <button onclick="hidePhotoModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <img id="modalImage" src="" alt="" class="w-full h-auto max-h-96 object-contain">
        </div>
    </div>

    <script>
    function showPhotoModal(photoUrl, cowCode) {
        document.getElementById('modalImage').src = photoUrl;
        document.getElementById('modalTitle').textContent = 'Foto Sapi - ' + cowCode;
        document.getElementById('photoModal').classList.remove('hidden');
    }

    function hidePhotoModal() {
        document.getElementById('photoModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('photoModal').addEventListener('click', function(e) {
        if (e.target === this) {
            hidePhotoModal();
        }
    });
    </script>
</x-app-layout>
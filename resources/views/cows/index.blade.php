<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800 leading-tight">
            Data Sapi
        </h2>
        <p class="text-sm text-gray-500 mt-1">Daftar semua sapi yang terdaftar di RPH</p>
    </x-slot>

    <!-- Tombol Tambah -->
    <div class="flex justify-start mb-4">
        <a href="{{ route('cows.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg shadow-md hover:bg-green-700">
            Registrasi Sapi
        </a>
    </div>

    <!-- Tabel Data -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden">
        <table class="w-full text-sm text-left text-gray-600">
            <thead>
                <tr class="bg-blue-600 text-white text-xs uppercase">
                    <th class="px-6 py-3 rounded-tl-lg">No</th>
                    <th class="px-6 py-3">Kode Sapi</th>
                    <th class="px-6 py-3">Pemilik</th>
                    <th class="px-6 py-3">Status PMK</th>
                    <th class="px-6 py-3">Tanggal Input</th>
                    <th class="px-6 py-3 rounded-tr-lg">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($cows as $index => $cow)
                    <tr class="hover:bg-gray-50 transition">
                        <!-- Nomor urut -->
                        <td class="px-6 py-4 text-gray-500">{{ $index + 1 }}</td>

                        <!-- Kode sapi -->
                        <td class="px-6 py-4 font-semibold text-blue-600 hover:underline">
                            <a href="{{ route('cows.show', $cow->id) }}">{{ $cow->kode_sapi }}</a>
                        </td>

                        <td class="px-6 py-4 text-gray-700">{{ $cow->pemilik }}</td>
                        <td class="px-6 py-4">
                            @if($cow->status_pmk === 'sehat')
                                <span class="px-3 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">Sehat</span>
                            @else
                                <span class="px-3 py-1 text-xs font-medium text-red-800 bg-red-100 rounded-full">Suspect</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $cow->created_at->format('d-m-Y') }}</td>

                        <!-- Tombol hapus -->
                        <td class="px-6 py-4">
                            <form action="{{ route('cows.destroy', $cow->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus sapi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-400">
                            Belum ada data sapi
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>

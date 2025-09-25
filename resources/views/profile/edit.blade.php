{{-- resources/views/cows/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800 leading-tight">
            Edit Data Sapi — {{ $cow->kode_sapi }}
        </h2>
    </x-slot>

    <div class="bg-white shadow-lg rounded-xl p-6 max-w-xl">
        <form action="{{ route('cows.update', $cow->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Kode Sapi --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Kode Sapi</label>
                <input
                    type="text"
                    name="kode_sapi"
                    value="{{ old('kode_sapi', $cow->kode_sapi) }}"
                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                    required
                >
                @error('kode_sapi')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pemilik --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Pemilik</label>
                <input
                    type="text"
                    name="pemilik"
                    value="{{ old('pemilik', $cow->pemilik) }}"
                    class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                    required
                >
                @error('pemilik')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('cows.index') }}"
                   class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                   Batal
                </a>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800 leading-tight">
            Registrasi Sapi
        </h2>
    </x-slot>

    <div class="bg-white shadow-lg rounded-xl p-6 max-w-2xl mx-auto">
        <form action="{{ route('cows.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Kolom Kiri -->
                <div>
                    <!-- Kode Sapi -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Kode Sapi <span class="text-red-500">*</span></label>
                        <input type="text" name="kode_sapi" value="{{ old('kode_sapi') }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 @error('kode_sapi') border-red-500 @enderror" 
                               placeholder="Contoh: SP001"
                               required>
                        @error('kode_sapi')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Pemilik -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Pemilik <span class="text-red-500">*</span></label>
                        <input type="text" name="pemilik" value="{{ old('pemilik') }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 @error('pemilik') border-red-500 @enderror" 
                               placeholder="Nama lengkap pemilik"
                               required>
                        @error('pemilik')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div>
                    <!-- Upload Foto -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Foto Sapi</label>
                        <input type="file" name="foto" accept="image/*" onchange="previewImage()"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 @error('foto') border-red-500 @enderror">
                        <p class="text-gray-500 text-sm mt-1">JPG, PNG, GIF. Maksimal 2MB</p>
                        @error('foto')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Preview Foto -->
                    <div class="mb-4">
                        <img id="preview" src="#" alt="Preview Foto" 
                             class="w-full max-w-xs h-48 object-cover rounded-lg border border-gray-300 hidden">
                    </div>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end mt-6">
                <a href="{{ route('cows.index') }}" 
                   class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg mr-3 hover:bg-gray-400 transition">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>

    <script>
    function previewImage() {
        const file = document.querySelector('input[name="foto"]').files[0];
        const preview = document.getElementById('preview');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            preview.classList.add('hidden');
        }
    }
    </script>
</x-app-layout>
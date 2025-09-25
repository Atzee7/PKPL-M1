<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800 leading-tight">
            Pengaturan Akun
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto bg-white shadow-lg rounded-lg p-6" x-data="{ editMode: false }">

        {{-- Mode View --}}
        <div x-show="!editMode" class="text-center">
            <img src="{{ $user->profile_image
                ? asset('storage/profile_images/' . $user->profile_image)
                : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random' }}"
                alt="Foto Profil" class="w-28 h-28 rounded-full mx-auto mb-4">

            <h3 class="text-lg font-semibold">{{ $user->name }}</h3>
            <p class="text-gray-500">{{ $user->username ?? '-' }}</p>

            <button @click="editMode = true"
                class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                Edit Profile
            </button>
        </div>

        {{-- Mode Edit (tanpa username & foto profil) --}}
        <div x-show="editMode" class="mt-4">
            <form action="{{ route('settings.update') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 font-medium">Nama</label>
                    <input type="text" name="name" value="{{ $user->name }}"
                        class="mt-2 block w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200">
                </div>

                <div class="flex justify-between">
                    <button type="button" @click="editMode = false"
                        class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">
            Laporan
        </h2>
        <p class="text-sm text-gray-500 mt-1">Laporan di RPH</p>
    </x-slot>

    <div class="bg-white p-6 shadow rounded-lg">
        <h3 class="font-bold mb-2">Laporan</h3>
        <p class="text-gray-600 mb-4">
            Total sapi minggu ini: {{ $total }} ({{ $sehat }} sehat, {{ $suspect }} suspect).
        </p>
        <a href="{{ route('reports.download') }}"
           class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded shadow">
            Download PDF
        </a>
    </div>
</x-app-layout>

<x-layouts.app title="Trend Berita">
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-900">Trend Berita</h1>
        <p class="mt-1 text-sm text-gray-500">Jumlah berita per hari, minggu, atau bulan.</p>
    </div>

    <x-card>
        <x-empty-state
            title="Belum ada data tren"
            description="Grafik tren dan perbandingan periode dibangun pada Tahap 4."
        />
    </x-card>
</x-layouts.app>

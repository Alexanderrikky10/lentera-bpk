<x-layouts.app title="Dashboard">
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-900">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500">
            Ringkasan pemberitaan BPK RI Perwakilan Provinsi Kalimantan Barat.
        </p>
    </div>

    <x-card title="Ringkasan Pemberitaan">
        <x-empty-state
            title="Belum ada data berita"
            description="Metrik, grafik 12 bulan, top 5 isu dan media akan tampil setelah berita ditambahkan."
        />
    </x-card>
</x-layouts.app>

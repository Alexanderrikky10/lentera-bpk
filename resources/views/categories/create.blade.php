<x-layouts.app title="Tambah Kategori" subtitle="Kategori dipakai sebagai pilihan pada form berita">
    <x-card>
        <x-category-form :action="route('categories.store')" submit-label="Simpan Kategori" />
    </x-card>
</x-layouts.app>

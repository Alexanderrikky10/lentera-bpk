<x-layouts.app title="Ubah Kategori" :subtitle="'Mengubah: '.$category->name">
    <x-card>
        <x-category-form
            :action="route('categories.update', $category)"
            method="PUT"
            :category="$category"
            submit-label="Simpan Perubahan"
        />
    </x-card>
</x-layouts.app>

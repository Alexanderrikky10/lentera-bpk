<x-layouts.app title="Ubah Folder" :subtitle="$folder->title">
    <x-card>
        <x-lensa-folder-form
            :action="route('lensa.folders.update', $folder)"
            method="PUT"
            :folder="$folder"
            submit-label="Simpan Perubahan"
        />
    </x-card>
</x-layouts.app>

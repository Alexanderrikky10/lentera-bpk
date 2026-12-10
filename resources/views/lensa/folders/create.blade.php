<x-layouts.app title="Buat Folder" :subtitle="'Lensa '.$monthLabel.' '.$year">
    <x-card>
        <x-lensa-folder-form
            :action="route('lensa.folders.store', ['year' => $year, 'month' => $month])"
            :year="$year"
            :month="$month"
            :month-label="$monthLabel"
            submit-label="Simpan Folder"
        />
    </x-card>
</x-layouts.app>

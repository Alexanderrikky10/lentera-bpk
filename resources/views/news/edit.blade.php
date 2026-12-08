<x-layouts.app title="Ubah Berita" subtitle="Perbarui data arsip berita">
    <x-card>
        <x-news-form
            :action="route('news.update', $news)"
            method="PUT"
            :news="$news"
            :categories="$categories"
            :media-suggestions="$mediaSuggestions"
            :issue-suggestions="$issueSuggestions"
            submit-label="Simpan Perubahan"
        />
    </x-card>
</x-layouts.app>

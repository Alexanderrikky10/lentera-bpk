<x-layouts.app title="Tambah Berita" subtitle="Simpan satu berita ke arsip pemberitaan">
    @if (session('restorable_news_id'))
        <x-card class="mb-4">
            <p class="text-sm font-medium text-gray-900">URL ini milik berita yang sudah dihapus.</p>
            <p class="mt-1 text-xs text-gray-500">
                Pulihkan berita tersebut agar tidak perlu memasukkan ulang datanya.
            </p>

            <form method="POST" action="{{ route('news.restore', session('restorable_news_id')) }}" class="mt-3">
                @csrf
                <button type="submit" class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Pulihkan berita terhapus
                </button>
            </form>
        </x-card>
    @endif

    <x-card>
        <x-news-form
            :action="route('news.store')"
            :categories="$categories"
            :media-suggestions="$mediaSuggestions"
            :issue-suggestions="$issueSuggestions"
            submit-label="Simpan Berita"
        />
    </x-card>
</x-layouts.app>

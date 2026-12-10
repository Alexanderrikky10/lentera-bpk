<x-layouts.app title="Ubah Dokumentasi" :subtitle="$document->name">
    <x-card class="mb-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wide text-muted-soft">Dokumentasi saat ini</p>
                <p class="mt-1 text-[13.5px] font-semibold text-ink">{{ $document->file_name }}</p>
                <p class="mt-1 text-[11.5px] text-muted-soft">
                    {{ $document->isImage() ? 'Foto' : 'Video' }} · {{ $document->humanSize() }} ·
                    {{ $document->activity_date?->format('d/m/Y') }}
                </p>
            </div>

            <a href="{{ route('lensa.folders.show', $document->folder) }}" class="btn-secondary">Kembali ke Folder</a>
        </div>

        <div class="mt-4 overflow-hidden rounded-xl border border-line bg-black/[0.04]">
            @if ($document->isImage())
                <img
                    src="{{ route('lensa.documents.file', $document) }}"
                    alt="{{ $document->name }}"
                    class="max-h-72 w-full object-contain"
                >
            @else
                <video controls preload="metadata" class="max-h-72 w-full bg-black">
                    <source src="{{ route('lensa.documents.file', $document) }}" type="{{ $document->mime_type }}">
                    Browser Anda tidak mendukung pemutar video.
                </video>
            @endif
        </div>
    </x-card>

    <x-card title="Ubah Data Dokumentasi">
        <x-lensa-document-form
            :action="route('lensa.documents.update', $document)"
            method="PUT"
            :folder="$document->folder"
            :document="$document"
            :categories="$categories"
            :open="true"
            :show-trigger="false"
            submit-label="Simpan Perubahan"
        />
    </x-card>
</x-layouts.app>

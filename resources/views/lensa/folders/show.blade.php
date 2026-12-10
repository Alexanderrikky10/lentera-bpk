@php
    $monitor = $monitor ?? false;
    $monthRoute = $monitor ? 'pemantau.lensa.month' : 'lensa.month';
    $fileRoute = $monitor ? 'pemantau.lensa.documents.file' : 'lensa.documents.file';
@endphp

<x-layouts.app :monitor="$monitor" :title="$folder->title" :subtitle="'Lensa '.$folder->periodLabel()">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route($monthRoute, ['year' => $folder->year, 'month' => $folder->month]) }}" class="btn-secondary">
            Kembali ke {{ $folder->monthLabel() }} {{ $folder->year }}
        </a>

        @unless ($monitor)
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('lensa.folders.edit', $folder) }}" class="btn-secondary">Ubah Folder</a>
                <x-confirm-delete
                    :action="route('lensa.folders.destroy', $folder)"
                    label="Hapus Folder"
                    title="Hapus folder ini?"
                    message="Folder hanya bisa dihapus bila sudah tidak berisi dokumentasi."
                    class="btn-secondary text-accent"
                />
            </div>
        @endunless
    </div>

    @if (! $monitor && $errors->has('folder'))
        <div class="mb-4 rounded-xl border border-accent/20 bg-accent/[0.06] px-4 py-3 text-[13px] font-medium text-accent">
            {{ $errors->first('folder') }}
        </div>
    @endif

    <x-card class="mb-4">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                @if ($folder->description)
                    <p class="text-[13.5px] leading-relaxed text-muted">{{ $folder->description }}</p>
                @else
                    <p class="text-[13px] text-muted-soft">Belum ada deskripsi folder.</p>
                @endif

                <p class="mt-3 text-[11.5px] text-muted-soft">
                    @unless ($monitor)
                        {{ $folder->creator?->name ?? '—' }} ·
                    @endunless
                    dibuat {{ $folder->created_at?->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="flex items-center gap-2">
                <x-badge tone="brand">{{ $folder->documents_count }} dokumentasi</x-badge>
                <x-badge tone="gold">{{ $folder->periodLabel() }}</x-badge>
            </div>
        </div>
    </x-card>

    @unless ($monitor)
        <x-card class="mb-4">
            <x-lensa-document-form
                :action="route('lensa.documents.store', $folder)"
                :folder="$folder"
                :categories="$categories"
                submit-label="Unggah Dokumentasi"
            />
        </x-card>
    @endunless

    <x-card title="Daftar Dokumentasi" :description="$documents->total().' dokumentasi pada folder ini'">
        @if ($documents->isEmpty())
            <x-empty-state
                title="Belum ada dokumentasi"
                :description="$monitor
                    ? 'Belum ada dokumentasi yang dipublikasikan pada folder ini.'
                    : 'Klik “Tambah Dokumentasi” untuk mengunggah foto atau video kegiatan.'"
            />
        @else
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($documents as $document)
                    <article class="overflow-hidden rounded-2xl border border-line bg-white">
                        <div class="flex h-44 items-center justify-center bg-black/[0.04]">
                            @if ($document->isImage())
                                <img
                                    src="{{ route($fileRoute, $document) }}"
                                    alt="{{ $document->name }}"
                                    loading="lazy"
                                    class="h-44 w-full object-cover"
                                >
                            @else
                                <video controls preload="metadata" class="h-44 w-full bg-black object-contain">
                                    <source src="{{ route($fileRoute, $document) }}" type="{{ $document->mime_type }}">
                                    Browser Anda tidak mendukung pemutar video.
                                </video>
                            @endif
                        </div>

                        <div class="p-4">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-badge tone="gold">{{ $document->category?->name }}</x-badge>
                                <span class="text-[11.5px] text-muted-soft">
                                    {{ $document->activity_date?->format('d/m/Y') }}
                                </span>
                            </div>

                            <h3 class="mt-2 text-[14px] font-semibold leading-snug text-ink">{{ $document->name }}</h3>

                            @if ($document->description)
                                <p class="mt-1 line-clamp-3 text-[12.5px] leading-relaxed text-muted">
                                    {{ $document->description }}
                                </p>
                            @endif

                            <p class="mt-2 text-[11px] text-muted-soft">
                                {{ $document->humanSize() }}
                                @unless ($monitor)
                                    · {{ $document->creator?->name ?? '—' }}
                                @endunless
                            </p>

                            @unless ($monitor)
                                <div class="mt-3 flex items-center gap-3">
                                    <a href="{{ route('lensa.documents.edit', $document) }}" class="text-[13px] font-medium text-brand hover:text-brand/80">
                                        Ubah
                                    </a>
                                    <x-confirm-delete
                                        :action="route('lensa.documents.destroy', $document)"
                                        title="Hapus dokumentasi ini?"
                                        message="Berkas foto/video juga akan dihapus permanen."
                                    />
                                </div>
                            @endunless
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $documents->links() }}
            </div>
        @endif
    </x-card>
</x-layouts.app>


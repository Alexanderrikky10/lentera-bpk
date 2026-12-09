@php
    $monitor = $monitor ?? false;
@endphp

<x-layouts.app :monitor="$monitor" :title="$news->title" :subtitle="$news->media?->name.' · '.$news->category?->name.' · '.$news->published_at?->format('d/m/Y')">
    <div class="mb-4 flex flex-wrap items-center justify-end gap-2">
        <a href="{{ $monitor ? route('pemantau.news.index') : route('news.index') }}" class="btn-secondary">
            Kembali
        </a>

        @if ($monitor)
            <a
                href="{{ $news->url }}"
                target="_blank"
                rel="noopener noreferrer"
                class="btn-primary"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                </svg>
                Baca berita asli
            </a>
        @else
            <a href="{{ route('news.edit', $news) }}" class="btn-primary">
                Ubah
            </a>
            <x-confirm-delete :action="route('news.destroy', $news)" class="btn-secondary text-accent" />
        @endif
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <x-card class="lg:col-span-2" title="Ringkasan">
            <p class="whitespace-pre-line text-[13.5px] leading-relaxed text-muted">{{ $news->summary }}</p>
        </x-card>

        <x-card title="Detail">
            <dl class="space-y-3.5 text-[13.5px]">
                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-muted-soft">Media</dt>
                    <dd class="mt-0.5 font-medium text-ink">{{ $news->media?->name }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-muted-soft">Kategori</dt>
                    <dd class="mt-0.5 font-medium text-ink">{{ $news->category?->name }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-muted-soft">Isu/kasus</dt>
                    <dd class="mt-0.5 font-medium text-ink">{{ $news->issue?->name ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-muted-soft">Tanggal publikasi</dt>
                    <dd class="mt-0.5 font-medium text-ink">{{ $news->published_at?->format('d/m/Y') }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-muted-soft">URL berita</dt>
                    <dd class="mt-0.5">
                        <a
                            href="{{ $news->url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="break-all font-medium text-brand hover:text-brand/80"
                        >
                            {{ $news->url }}
                        </a>
                    </dd>
                </div>

                @unless ($monitor)
                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-muted-soft">Diarsipkan oleh</dt>
                        <dd class="mt-0.5 font-medium text-ink">{{ $news->creator?->name ?? '—' }}</dd>
                    </div>

                    <div>
                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-muted-soft">Terakhir diperbarui</dt>
                        <dd class="mt-0.5 font-medium text-ink">{{ $news->updated_at?->format('d/m/Y H:i') }}</dd>
                    </div>
                @endunless
            </dl>
        </x-card>
    </div>
</x-layouts.app>

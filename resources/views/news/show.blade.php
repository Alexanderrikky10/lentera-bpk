<x-layouts.app :title="$news->title" :subtitle="$news->media?->name.' · '.$news->category?->name.' · '.$news->published_at?->format('d/m/Y')">
    <div class="mb-4 flex flex-wrap items-center justify-end gap-2">
        <a href="{{ route('news.index') }}" class="btn-secondary">
            Kembali
        </a>
        <a href="{{ route('news.edit', $news) }}" class="btn-primary">
            Ubah
        </a>
        <x-confirm-delete :action="route('news.destroy', $news)" class="btn-secondary text-accent" />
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

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-muted-soft">Diarsipkan oleh</dt>
                    <dd class="mt-0.5 font-medium text-ink">{{ $news->creator?->name ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-muted-soft">Terakhir diperbarui</dt>
                    <dd class="mt-0.5 font-medium text-ink">{{ $news->updated_at?->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </x-card>
    </div>
</x-layouts.app>

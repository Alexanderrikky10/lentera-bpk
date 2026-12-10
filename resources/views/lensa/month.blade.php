@php
    $monitor = $monitor ?? false;
    $indexRoute = $monitor ? 'pemantau.lensa.index' : 'lensa.index';
    $monthRoute = $monitor ? 'pemantau.lensa.month' : 'lensa.month';
    $folderRoute = $monitor ? 'pemantau.lensa.folders.show' : 'lensa.folders.show';
@endphp

<x-layouts.app
    :monitor="$monitor"
    :title="'Lensa '.$monthLabel.' '.$year"
    subtitle="Folder dokumentasi kegiatan pada bulan ini"
>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route($indexRoute, ['year' => $year]) }}" class="btn-secondary">Kembali</a>
            <a href="{{ route($monthRoute, $previous) }}" class="btn-secondary">
                ← {{ \App\Models\LensaFolder::MONTHS[$previous['month']] }} {{ $previous['year'] }}
            </a>
            <a href="{{ route($monthRoute, $next) }}" class="btn-secondary">
                {{ \App\Models\LensaFolder::MONTHS[$next['month']] }} {{ $next['year'] }} →
            </a>
        </div>

        @unless ($monitor)
            <a href="{{ route('lensa.folders.create', ['year' => $year, 'month' => $month]) }}" class="btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Buat Folder
            </a>
        @endunless
    </div>

    @if (! $monitor && $errors->has('folder'))
        <div class="mb-4 rounded-xl border border-accent/20 bg-accent/[0.06] px-4 py-3 text-[13px] font-medium text-accent">
            {{ $errors->first('folder') }}
        </div>
    @endif

    <x-card>
        @if ($folders->isEmpty())
            <x-empty-state
                title="Belum ada folder"
                :description="$monitor
                    ? 'Belum ada dokumentasi kegiatan yang dipublikasikan pada bulan ini.'
                    : 'Buat folder untuk mulai menyimpan dokumentasi foto atau video pada bulan ini.'"
            />
        @else
            <p class="mb-3 text-[12px] text-muted-soft">
                {{ $folders->count() }} folder · {{ $folders->sum('documents_count') }} dokumentasi
            </p>

            <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
                @foreach ($folders as $folder)
                    <div class="rounded-2xl border border-line p-4 transition hover:border-brand/30">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route($folderRoute, $folder) }}" class="text-[14px] font-semibold text-ink hover:text-brand">
                                    {{ $folder->title }}
                                </a>

                                @if ($folder->description)
                                    <p class="mt-1 line-clamp-2 text-[12.5px] leading-relaxed text-muted">
                                        {{ $folder->description }}
                                    </p>
                                @endif
                            </div>

                            <x-badge tone="brand">{{ $folder->documents_count }} dokumentasi</x-badge>
                        </div>

                        <p class="mt-3 text-[11.5px] text-muted-soft">
                            @unless ($monitor)
                                {{ $folder->creator?->name ?? '—' }} ·
                            @endunless
                            diperbarui {{ $folder->updated_at?->format('d/m/Y H:i') }}
                        </p>

                        <div class="mt-3 flex items-center gap-3">
                            <a href="{{ route($folderRoute, $folder) }}" class="text-[13px] font-medium text-brand hover:text-brand/80">
                                Buka
                            </a>

                            @unless ($monitor)
                                <a href="{{ route('lensa.folders.edit', $folder) }}" class="text-[13px] font-medium text-muted hover:text-ink">
                                    Ubah
                                </a>
                                <x-confirm-delete
                                    :action="route('lensa.folders.destroy', $folder)"
                                    title="Hapus folder ini?"
                                    message="Folder hanya bisa dihapus bila sudah tidak berisi dokumentasi."
                                />
                            @endunless
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-card>
</x-layouts.app>

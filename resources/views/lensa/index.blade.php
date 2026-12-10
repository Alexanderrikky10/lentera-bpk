@php
    $monitor = $monitor ?? false;
@endphp

<x-layouts.app
    :monitor="$monitor"
    title="Lensa"
    :subtitle="$monitor
        ? 'Galeri dokumentasi kegiatan BPK RI Perwakilan Provinsi Kalimantan Barat'
        : 'Galeri dokumentasi kegiatan berupa foto dan video'"
>
    @php
        $totalFolders = collect($months)->sum('folders');
        $totalDocuments = collect($months)->sum('documents');
    @endphp

    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <form method="GET" action="{{ $monitor ? route('pemantau.lensa.index') : route('lensa.index') }}" class="flex items-end gap-2">
            <div>
                <label for="year" class="label">Tahun</label>
                <select id="year" name="year" class="field mt-0 w-32" onchange="this.form.submit()">
                    @foreach ($years as $option)
                        <option value="{{ $option }}" @selected($option === $year)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-secondary">Tampilkan</button>
        </form>

        <div class="flex flex-wrap items-center gap-2 text-[12px] text-muted-soft">
            <x-badge tone="brand">{{ $totalFolders }} folder</x-badge>
            <x-badge tone="gold">{{ $totalDocuments }} dokumentasi</x-badge>
            <span>pada tahun {{ $year }}</span>
            @unless ($monitor)
                <a href="{{ route('lensa.categories.index') }}" class="btn-secondary">Kategori Kegiatan</a>
            @endunless
        </div>
    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($months as $month)
            <a
                href="{{ $monitor
                    ? route('pemantau.lensa.month', ['year' => $year, 'month' => $month['month']])
                    : route('lensa.month', ['year' => $year, 'month' => $month['month']]) }}"
                class="group rounded-2xl border border-line bg-white p-5 transition hover:border-brand/30 hover:bg-brand/[0.02]"
            >
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10.5px] font-semibold uppercase tracking-widest text-muted-soft">{{ $year }}</p>
                        <h2 class="mt-1 text-lg font-bold tracking-tight text-ink group-hover:text-brand">
                            {{ $month['label'] }}
                        </h2>
                    </div>

                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand/10 text-[13px] font-bold text-brand">
                        {{ $month['folders'] }}
                    </span>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <x-badge :tone="$month['folders'] > 0 ? 'brand' : 'neutral'">
                        {{ $month['folders'] }} folder
                    </x-badge>
                    <x-badge :tone="$month['documents'] > 0 ? 'gold' : 'neutral'">
                        {{ $month['documents'] }} dokumentasi
                    </x-badge>
                </div>
            </a>
        @endforeach
    </div>
</x-layouts.app>

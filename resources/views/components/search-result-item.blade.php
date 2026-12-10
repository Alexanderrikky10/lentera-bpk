@props(['type', 'item'])

@switch($type)
    @case('news')
        <a href="{{ route('news.show', $item) }}" class="font-semibold text-ink hover:text-brand">
            {{ $item->title }}
        </a>
        <p class="mt-1 text-[11.5px] text-muted-soft">
            {{ $item->published_at?->format('d/m/Y') }}
            · {{ $item->media?->name }}
            · {{ $item->category?->name }}
        </p>
        @break

    @case('category')
        <a href="{{ route('news.index', ['category_id' => $item->id]) }}" class="font-semibold text-ink hover:text-brand">
            {{ $item->name }}
        </a>
        <p class="mt-1 text-[11.5px] text-muted-soft">Lihat berita dengan kategori ini</p>
        @break

    @case('media')
        <a href="{{ route('news.index', ['media_id' => $item->id]) }}" class="font-semibold text-ink hover:text-brand">
            {{ $item->name }}
        </a>
        <p class="mt-1 text-[11.5px] text-muted-soft">Lihat berita dari media ini</p>
        @break

    @case('issue')
        <a href="{{ route('news.index', ['issue_id' => $item->id]) }}" class="font-semibold text-ink hover:text-brand">
            {{ $item->name }}
        </a>
        <p class="mt-1 text-[11.5px] text-muted-soft">Lihat berita dengan isu ini</p>
        @break

    @case('lensa_folder')
        <a href="{{ route('lensa.folders.show', $item) }}" class="font-semibold text-ink hover:text-brand">
            {{ $item->title }}
        </a>
        <p class="mt-1 text-[11.5px] text-muted-soft">
            {{ $item->periodLabel() }} · {{ $item->documents_count }} dokumentasi
        </p>
        @break

    @case('lensa_document')
        <a href="{{ route('lensa.documents.edit', $item) }}" class="font-semibold text-ink hover:text-brand">
            {{ $item->name }}
        </a>
        <p class="mt-1 text-[11.5px] text-muted-soft">
            {{ $item->category?->name }} · {{ $item->folder?->title }}
            · {{ $item->activity_date?->format('d/m/Y') }}
        </p>
        @break

    @case('user')
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('users.edit', $item) }}" class="font-semibold text-ink hover:text-brand">
                {{ $item->name }}
            </a>
            <x-badge :tone="$item->isSuperuser() ? 'brand' : 'neutral'">{{ $item->role->label() }}</x-badge>
            <x-badge :tone="$item->is_active ? 'mint' : 'peach'">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
        </div>
        <p class="mt-1 text-[11.5px] text-muted-soft">{{ $item->username }} · {{ $item->email }}</p>
        @break
@endswitch

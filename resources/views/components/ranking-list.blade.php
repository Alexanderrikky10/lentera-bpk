@props(['title', 'rows', 'emptyTitle', 'emptyDescription', 'param', 'extra' => [], 'routeName' => 'news.index'])

@php
    $format = fn (int $value) => number_format($value, 0, ',', '.');
    $percent = fn (float $value) => number_format($value, 1, ',', '').'%';
@endphp

<x-card :title="$title" description="Klik baris untuk membuka arsip terfilter">
    @if ($rows->isEmpty())
        <x-empty-state :title="$emptyTitle" :description="$emptyDescription" />
    @else
        <ol class="space-y-1">
            @foreach ($rows as $index => $row)
                <li>
                    <a
                        href="{{ route($routeName, array_merge($extra, [$param => $row->group_id])) }}"
                        class="flex items-center gap-3 rounded-lg px-2 py-2 hover:bg-black/[0.03]"
                    >
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-black/[0.04] text-[11px] font-bold text-muted">
                            {{ $index + 1 }}
                        </span>

                        <span class="min-w-0 flex-1">
                            <span class="flex items-center justify-between gap-2">
                                <span class="truncate text-[13px] font-semibold text-ink">{{ $row->name }}</span>
                                <span class="shrink-0 text-[12px] text-muted-soft">
                                    {{ $format((int) $row->total) }} · {{ $percent($row->percentage) }}
                                </span>
                            </span>
                            <span class="mt-1 block h-1.5 w-full overflow-hidden rounded-full bg-black/[0.05]">
                                <span class="block h-full rounded-full bg-brand" style="width: {{ max(3, $row->percentage) }}%"></span>
                            </span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ol>
    @endif
</x-card>

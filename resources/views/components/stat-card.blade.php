@props(['label', 'value' => '—', 'hint' => null, 'tone' => 'brand'])

@php
    $tones = [
        'brand' => 'bg-brand/10 text-brand',
        'soft' => 'bg-brand-soft/25 text-[#5b63c9]',
        'mint' => 'bg-[#ddf3e6] text-[#2f8f5b]',
        'peach' => 'bg-[#fde6dd] text-accent',
    ];
@endphp

<div {{ $attributes->class(['flex items-center gap-3.5 rounded-2xl border border-line bg-white px-5 py-4']) }}>
    @isset($icon)
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full {{ $tones[$tone] ?? $tones['brand'] }}">
            {{ $icon }}
        </span>
    @endisset

    <div class="min-w-0">
        <p class="truncate text-[13px] text-muted">{{ $label }}</p>
        <p class="mt-0.5 truncate text-2xl font-bold tracking-tight text-ink">{{ $value }}</p>

        @if ($hint)
            <p class="mt-0.5 truncate text-[11px] text-muted-soft">{{ $hint }}</p>
        @endif
    </div>
</div>

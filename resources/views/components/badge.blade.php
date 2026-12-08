@props(['tone' => 'neutral'])

@php
    $tones = [
        'neutral' => 'bg-black/[0.05] text-muted',
        'brand' => 'bg-brand/10 text-brand',
        'soft' => 'bg-brand-soft/25 text-[#5b63c9]',
        'mint' => 'bg-[#ddf3e6] text-[#2f8f5b]',
        'peach' => 'bg-[#fde6dd] text-accent',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center whitespace-nowrap rounded-lg px-2 py-1 text-[11px] font-medium', $tones[$tone] ?? $tones['neutral']]) }}>
    {{ $slot }}
</span>

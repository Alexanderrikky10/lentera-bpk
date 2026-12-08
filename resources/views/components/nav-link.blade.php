@props(['href', 'active' => false])

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
        'bg-black/[0.05] font-semibold text-ink' => $active,
        'font-medium text-muted hover:bg-black/[0.03] hover:text-ink' => ! $active,
    ]) }}
>
    {{ $slot }}
</a>

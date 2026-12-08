@props(['href', 'active' => false])

<a
    href="{{ $href }}"
    {{ $attributes->class([
        'relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13.5px] transition',
        'bg-brand/[0.08] font-bold text-brand' => $active,
        'font-semibold text-muted hover:bg-black/[0.03] hover:text-ink' => ! $active,
    ]) }}
>
    @if ($active)
        <span class="absolute left-1 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-full bg-gold"></span>
    @endif

    {{ $slot }}
</a>

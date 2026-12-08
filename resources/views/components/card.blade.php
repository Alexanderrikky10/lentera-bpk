@props(['title' => null, 'description' => null])

<div {{ $attributes->class(['rounded-2xl border border-line bg-white p-5']) }}>
    @if ($title || isset($actions))
        <div class="mb-4 flex items-start justify-between gap-3">
            <div class="flex items-center gap-2">
                @isset($icon)
                    <span class="text-muted">{{ $icon }}</span>
                @endisset

                <div>
                    <h2 class="text-[14.5px] font-semibold text-ink">{{ $title }}</h2>

                    @if ($description)
                        <p class="mt-0.5 text-[12px] text-muted-soft">{{ $description }}</p>
                    @endif
                </div>
            </div>

            @isset($actions)
                <div class="flex shrink-0 items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    {{ $slot }}
</div>

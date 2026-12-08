@props(['title' => null, 'description' => null])

<div {{ $attributes->class(['bg-white rounded-xl shadow-sm border border-gray-100 p-5']) }}>
    @if ($title)
        <div class="mb-4">
            <h2 class="text-sm font-semibold text-gray-900">{{ $title }}</h2>

            @if ($description)
                <p class="mt-1 text-xs text-gray-500">{{ $description }}</p>
            @endif
        </div>
    @endif

    {{ $slot }}
</div>

@props(['title' => 'Belum ada data', 'description' => null])

<div class="flex flex-col items-center justify-center px-4 py-10 text-center">
    <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
    </svg>

    <p class="mt-3 text-sm font-medium text-gray-900">{{ $title }}</p>

    @if ($description)
        <p class="mt-1 max-w-sm text-xs text-gray-500">{{ $description }}</p>
    @endif

    {{ $slot }}
</div>

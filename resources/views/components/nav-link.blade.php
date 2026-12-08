@props(['href', 'active' => false])

<a href="{{ $href }}" {{ $attributes->class([
    'flex items-center gap-3 px-4 py-2 rounded-lg text-sm font-medium',
    'bg-blue-50 text-blue-700' => $active,
    'text-gray-600 hover:bg-gray-50 hover:text-gray-900' => ! $active,
]) }}>
    {{ $slot }}
</a>

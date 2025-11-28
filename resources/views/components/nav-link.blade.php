@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 pb-1 text-xs font-bold text-blue-600 focus:outline-none transition duration-150 ease-in-out whitespace-nowrap'
            : 'inline-flex items-center px-1 pt-1 pb-1 text-xs font-bold text-gray-800 hover:text-blue-600 focus:outline-none focus:text-blue-600 transition duration-150 ease-in-out whitespace-nowrap';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

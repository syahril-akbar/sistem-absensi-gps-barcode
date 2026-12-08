@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-lg px-3 py-2 text-start text-sm font-semibold text-white bg-[#0B3D91] shadow-2xs dark:bg-blue-600 dark:text-white focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full rounded-lg px-3 py-2 text-start text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 hover:text-gray-900 dark:hover:bg-gray-700/60 dark:hover:text-white focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
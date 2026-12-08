@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center rounded-lg bg-[#0B3D91] px-3.5 py-2 text-sm font-semibold leading-5 text-white shadow-2xs transition duration-150 ease-in-out dark:bg-blue-600 dark:text-white'
            : 'inline-flex items-center rounded-lg px-3.5 py-2 text-sm font-medium leading-5 text-gray-600 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
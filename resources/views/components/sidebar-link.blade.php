@props(['active' => false, 'label' => ''])

@php
  $baseClasses = $active
      ? 'bg-[#0B3D91] font-semibold text-white shadow-2xs dark:bg-blue-600 dark:text-white'
      : 'font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700/60 dark:hover:text-white';

  $iconBoxClasses = $active
      ? 'bg-white/15 text-white'
      : 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400';
@endphp

<a {{ $attributes->merge([
    'title' => $label,
    'aria-current' => $active ? 'page' : null,
    'class' =>
        'flex items-center rounded-lg text-xs whitespace-nowrap transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B3D91] ' .
        $baseClasses,
]) }} :class="$store.sidebar.collapsed ? 'mx-auto h-9 w-9 justify-center p-0' : 'min-h-9 w-full justify-start gap-2.5 px-2.5 py-1.5'">
  <span x-show="!$store.sidebar.collapsed" x-cloak class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md transition-colors {{ $iconBoxClasses }}">
    {{ $icon }}
  </span>
  <span x-show="$store.sidebar.collapsed" x-cloak class="flex items-center justify-center">
    {{ $icon }}
  </span>
  <span x-show="!$store.sidebar.collapsed" x-cloak class="truncate">{{ $label }}</span>
</a>
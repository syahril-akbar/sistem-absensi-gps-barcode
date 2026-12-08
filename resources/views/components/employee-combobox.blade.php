@props([
    'users' => collect(),
    'selectedId' => null,
    'selectedLabel' => '',
    'inputId' => 'userId',
])

@php
  $userOptions = $users->map(fn ($u) => [
      'id' => (string) $u->id,
      'name' => $u->name,
      'label' => $u->name,
  ])->values();
@endphp

<div
  wire:key="employee-combobox-{{ md5(($selectedId ?? '') . '|' . $users->count()) }}"
  x-data="{
      open: false,
      selectedId: @js((string) ($selectedId ?? '')),
      selectedLabel: @js($selectedLabel),
      query: @js($selectedLabel),
      options: @js($userOptions),
      get filteredOptions() {
          const q = this.query.trim().toLowerCase();
          if (!q || (this.selectedLabel && this.query === this.selectedLabel)) {
              return this.options;
          }
          return this.options.filter(o =>
              o.name.toLowerCase().includes(q)
          );
      },
      openDropdown() {
          this.open = true;
          if (this.selectedId) {
              this.query = '';
          }
      },
      closeDropdown() {
          this.open = false;
          this.query = this.selectedLabel;
      },
      selectOption(opt) {
          this.selectedId = opt ? opt.id : '';
          this.selectedLabel = opt ? opt.label : '';
          this.query = this.selectedLabel;
          this.open = false;
          $wire.set('userId', opt ? opt.id : null);
      },
      clearSelection() {
          this.selectOption(null);
      }
  }"
  @click.outside="closeDropdown()"
  @keydown.escape.window="if (open) closeDropdown()"
  class="relative mt-2"
>
  <div class="relative flex items-center">
    <input
      type="text"
      id="{{ $inputId }}"
      x-model="query"
      @focus="openDropdown()"
      @click="openDropdown()"
      @input="open = true"
      autocomplete="off"
      :placeholder="selectedLabel || 'Ketik atau pilih nama pengguna...'"
      class="w-full rounded-xl border-gray-300 pr-16 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:focus:border-indigo-600 dark:focus:ring-indigo-600"
    />
    <div class="absolute inset-y-0 right-0 flex items-center gap-1 pr-2">
      <button
        type="button"
        x-show="selectedId !== ''"
        x-cloak
        @click.stop="clearSelection()"
        title="Hapus pilihan pengguna"
        class="rounded-md p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-800 dark:hover:text-gray-200"
      >
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
      <button
        type="button"
        @click="open ? closeDropdown() : openDropdown()"
        title="Buka daftar pengguna"
        class="rounded-md p-1 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"
      >
        <svg class="h-4 w-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
      </button>
    </div>
  </div>

  <div
    x-show="open"
    x-cloak
    x-transition.opacity.duration.150ms
    class="absolute z-50 mt-1.5 max-h-60 w-full overflow-y-auto rounded-xl border border-gray-200 bg-white py-1 shadow-lg dark:border-gray-700 dark:bg-gray-800"
  >
    <button
      type="button"
      @click="selectOption(null)"
      class="flex w-full items-center justify-between px-3 py-2 text-left text-xs font-medium hover:bg-indigo-50 dark:hover:bg-indigo-900/40"
      :class="selectedId === '' ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300' : 'text-gray-700 dark:text-gray-200'"
    >
      <span>Semua Pengguna</span>
      <span x-show="selectedId === ''" class="text-indigo-600 dark:text-indigo-400">✓</span>
    </button>

    <template x-for="opt in filteredOptions" :key="opt.id">
      <button
        type="button"
        @click="selectOption(opt)"
        class="flex w-full items-center justify-between px-3 py-2 text-left text-xs hover:bg-indigo-50 dark:hover:bg-indigo-900/40"
        :class="selectedId === opt.id ? 'bg-indigo-50 font-semibold text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300' : 'text-gray-700 dark:text-gray-200'"
      >
        <div class="truncate">
          <span x-text="opt.name" class="font-medium"></span>
        </div>
        <span x-show="selectedId === opt.id" class="ml-2 shrink-0 text-indigo-600 dark:text-indigo-400">✓</span>
      </button>
    </template>

    <div
      x-show="filteredOptions.length === 0"
      class="px-3 py-3 text-center text-xs text-gray-500 dark:text-gray-400"
    >
      Pengguna tidak ditemukan.
    </div>
  </div>
</div>

@if (Auth::user()->isAdmin)
  @php
    $adminName = Auth::user()->name;
    $adminParts = preg_split('/\s+/', trim($adminName)) ?: [];
    $adminInitials = count($adminParts) > 1
        ? strtoupper(substr($adminParts[0], 0, 1) . substr(end($adminParts), 0, 1))
        : strtoupper(substr($adminName, 0, 2));
  @endphp
  <aside x-data="{ accountOpen: false }"
    :class="$store.sidebar.collapsed ? 'lg:w-[60px]' : 'lg:w-60'"
    class="hidden rounded-xl border border-gray-200 bg-white text-gray-600 shadow-xs transition-[width] duration-200 ease-[cubic-bezier(0.22,1,0.36,1)] dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 lg:sticky lg:top-4 lg:z-30 lg:flex lg:h-[calc(100dvh-2rem)] lg:shrink-0 lg:flex-col">

    {{-- Tier 1: Logo Brand as Toggle Button --}}
    <div :class="$store.sidebar.collapsed ? 'justify-center px-1.5' : 'px-2.5'"
      class="flex h-14 shrink-0 items-center border-b border-slate-100 dark:border-gray-700">
      <button type="button"
        @click="$store.sidebar.toggle(); accountOpen = false"
        :aria-label="$store.sidebar.collapsed ? 'Perluas navigasi' : 'Ciutkan navigasi'"
        :title="$store.sidebar.collapsed ? 'Klik logo untuk memperluas navigasi' : 'Klik logo untuk menciutkan navigasi'"
        :class="$store.sidebar.collapsed ? 'justify-center' : 'w-full gap-2.5'"
        class="group flex cursor-pointer items-center rounded-md p-1.5 text-left transition-colors duration-150 hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B3D91] dark:hover:bg-gray-700/60">
        <x-application-mark class="h-8 w-auto shrink-0 object-contain" />
        <div x-show="!$store.sidebar.collapsed" x-cloak class="min-w-0 leading-tight">
          <span class="block truncate text-sm font-bold tracking-tight text-slate-900 dark:text-white">Sistem Absensi</span>
          <span class="block text-[10px] font-semibold tracking-wider text-slate-400 uppercase dark:text-gray-400">BAPEKOM VIII</span>
        </div>
      </button>
    </div>

    {{-- Tier 2: Navigation --}}
    <nav aria-label="Menu utama"
      :class="$store.sidebar.collapsed ? 'px-1.5' : 'px-2.5'"
      class="flex-1 space-y-1.5 overflow-y-auto overflow-x-hidden py-3">

      {{-- Menu Utama --}}
      <div x-show="!$store.sidebar.collapsed" x-cloak class="px-2 pb-1 pt-1 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-gray-500">Menu Utama</div>
      <x-sidebar-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')" label="Beranda">
        <x-slot name="icon"><x-heroicon-o-squares-2x2 class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>
      <x-sidebar-link href="{{ route('admin.barcodes') }}" :active="request()->routeIs('admin.barcodes')" label="Barcode">
        <x-slot name="icon"><x-heroicon-o-qr-code class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>
      <x-sidebar-link href="{{ route('admin.attendances') }}" :active="request()->routeIs('admin.attendances')" label="Absensi">
        <x-slot name="icon"><x-heroicon-o-clock class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>
      <x-sidebar-link href="{{ route('admin.employees') }}" :active="request()->routeIs('admin.employees')" label="Pengguna">
        <x-slot name="icon"><x-heroicon-o-users class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>
      <x-sidebar-link href="{{ route('admin.leave-requests') }}" :active="request()->routeIs('admin.leave-requests')" label="Ajukan Izin">
        <x-slot name="icon"><x-heroicon-o-envelope-open class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>

      {{-- Master Data --}}
      <div class="my-2 border-t border-slate-100 dark:border-gray-700"></div>
      <div x-show="!$store.sidebar.collapsed" x-cloak class="px-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-gray-500">Data Master</div>
      <x-sidebar-link href="{{ route('admin.masters.division') }}" :active="request()->routeIs('admin.masters.division')" label="Divisi">
        <x-slot name="icon"><x-heroicon-o-building-office class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>
      <x-sidebar-link href="{{ route('admin.masters.job-title') }}" :active="request()->routeIs('admin.masters.job-title')" label="Jabatan">
        <x-slot name="icon"><x-heroicon-o-briefcase class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>
      <x-sidebar-link href="{{ route('admin.masters.education') }}" :active="request()->routeIs('admin.masters.education')" label="Pendidikan">
        <x-slot name="icon"><x-heroicon-o-academic-cap class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>
      <x-sidebar-link href="{{ route('admin.masters.shift') }}" :active="request()->routeIs('admin.masters.shift')" label="Shift">
        <x-slot name="icon"><x-heroicon-o-bolt class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>
      <x-sidebar-link href="{{ route('admin.masters.holiday') }}" :active="request()->routeIs('admin.masters.holiday')" label="Hari Libur">
        <x-slot name="icon"><x-heroicon-o-calendar-days class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>
      <x-sidebar-link href="{{ route('admin.masters.admin') }}" :active="request()->routeIs('admin.masters.admin')" label="Manajemen Admin">
        <x-slot name="icon"><x-heroicon-o-shield-check class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>

      {{-- Import & Export --}}
      <div class="my-2 border-t border-slate-100 dark:border-gray-700"></div>
      <div x-show="!$store.sidebar.collapsed" x-cloak class="px-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-gray-500">Impor & Ekspor</div>
      <x-sidebar-link href="{{ route('admin.import-export.users') }}" :active="request()->routeIs('admin.import-export.users')" label="Pengguna / Admin">
        <x-slot name="icon"><x-heroicon-o-arrow-down-tray class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>
      <x-sidebar-link href="{{ route('admin.import-export.attendances') }}" :active="request()->routeIs('admin.import-export.attendances')" label="Absensi">
        <x-slot name="icon"><x-heroicon-o-arrow-up-tray class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>

      {{-- Pengaturan --}}
      <div class="my-2 border-t border-slate-100 dark:border-gray-700"></div>
      <div x-show="!$store.sidebar.collapsed" x-cloak class="px-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-gray-500">Pengaturan</div>
      <x-sidebar-link href="{{ route('admin.settings') }}" :active="request()->routeIs('admin.settings')" label="Pengaturan Umum">
        <x-slot name="icon"><x-heroicon-o-cog-6-tooth class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>
      <x-sidebar-link href="{{ route('admin.office-settings') }}" :active="request()->routeIs('admin.office-settings')" label="Informasi Kantor">
        <x-slot name="icon"><x-heroicon-o-building-office-2 class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>
      <x-sidebar-link href="{{ route('admin.pwa-settings') }}" :active="request()->routeIs('admin.pwa-settings')" label="Pengaturan PWA">
        <x-slot name="icon"><x-heroicon-o-device-phone-mobile class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>

      {{-- Sistem Terhubung --}}
      <div class="my-2 border-t border-slate-100 dark:border-gray-700"></div>
      <div x-show="!$store.sidebar.collapsed" x-cloak class="px-2 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-gray-500">Sistem Terhubung</div>
      <x-sidebar-link href="{{ route('logbook.sso') }}" target="_blank" rel="noopener noreferrer" :active="false" label="Kelola Logbook">
        <x-slot name="icon"><x-heroicon-o-book-open class="h-4 w-4 shrink-0" /></x-slot>
      </x-sidebar-link>

    </nav>

    {{-- Tier 3: Theme, PWA & User Account Menu --}}
    <div class="relative shrink-0 space-y-2 border-t border-slate-100 p-2.5 dark:border-gray-700"
      @click.outside="accountOpen = false"
      @keydown.escape.window="accountOpen = false">

      {{-- Account Trigger --}}
      <button type="button"
        @click="accountOpen = !accountOpen"
        aria-label="Menu akun"
        :aria-expanded="accountOpen"
        :title="$store.sidebar.collapsed ? '{{ $adminName }} (Admin)' : ''"
        :class="$store.sidebar.collapsed ? 'mx-auto h-10 w-10 justify-center p-0' : 'w-full gap-2.5 px-2 py-1.5'"
        class="flex cursor-pointer items-center rounded-lg text-left transition-colors duration-150 hover:bg-slate-100 dark:hover:bg-gray-700/60">
        <div class="relative shrink-0">
          @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
            <img class="h-8 w-8 rounded-lg object-cover shadow-xs" src="{{ Auth::user()->profile_photo_url }}" alt="{{ $adminName }}" />
          @else
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#0B3D91] text-xs font-bold text-white shadow-xs dark:bg-blue-600">
              {{ $adminInitials }}
            </span>
          @endif
          <span class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full border-2 border-white bg-emerald-500 dark:border-gray-800"></span>
        </div>
        <div x-show="!$store.sidebar.collapsed" x-cloak class="min-w-0 flex-1 leading-tight">
          <span class="block truncate text-xs font-semibold text-slate-900 dark:text-white">{{ $adminName }}</span>
          <span class="block truncate text-[11px] text-slate-500 dark:text-gray-400">Admin</span>
        </div>
        <svg x-show="!$store.sidebar.collapsed" x-cloak class="h-4 w-4 shrink-0 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
        </svg>
      </button>

      {{-- Account Popover --}}
      <div x-show="accountOpen" x-cloak
        x-transition.opacity.duration.150ms
        :class="$store.sidebar.collapsed ? 'bottom-0 left-full ml-3 w-60' : 'bottom-full left-0 right-0 mb-2'"
        class="absolute z-40 rounded-xl border border-slate-200 bg-white p-1.5 text-slate-700 shadow-lg dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
        <div class="mb-1 border-b border-slate-100 px-3 py-2 dark:border-gray-700">
          <p class="truncate text-xs font-semibold text-slate-900 dark:text-white">{{ $adminName }}</p>
          <p class="truncate font-mono text-[11px] text-slate-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
        </div>

        <a href="{{ route('profile.show') }}" @click="accountOpen = false"
          class="flex min-h-9 items-center gap-2.5 rounded-lg px-3 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-100 hover:text-slate-900 dark:text-gray-200 dark:hover:bg-gray-700">
          <x-heroicon-o-user class="h-4 w-4 shrink-0 text-slate-400" />
          <span>Profil</span>
        </a>

        <button type="button" @click="$store.darkMode.toggle()"
          class="flex min-h-9 w-full items-center justify-between rounded-lg px-3 text-xs font-medium text-slate-700 transition-colors hover:bg-slate-100 hover:text-slate-900 dark:text-gray-200 dark:hover:bg-gray-700">
          <span class="flex items-center gap-2.5">
            <x-heroicon-o-moon class="h-4 w-4 shrink-0 text-slate-400" x-show="!$store.darkMode.on" />
            <x-heroicon-o-sun class="h-4 w-4 shrink-0 text-amber-400" x-show="$store.darkMode.on" x-cloak />
            <span x-text="$store.darkMode.on ? 'Mode Terang' : 'Mode Gelap'"></span>
          </span>
        </button>

        <div class="my-1 border-t border-slate-100 dark:border-gray-700"></div>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit"
            class="flex min-h-9 w-full items-center gap-2.5 rounded-lg px-3 text-xs font-medium text-rose-600 transition-colors hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-900/30">
            <x-heroicon-o-arrow-right-start-on-rectangle class="h-4 w-4 shrink-0" />
            <span>Keluar</span>
          </button>
        </form>
      </div>
    </div>
  </aside>
@endif
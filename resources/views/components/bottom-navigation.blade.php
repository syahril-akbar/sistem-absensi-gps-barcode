@if (!Auth::user()->isAdmin)
  <nav
    aria-label="Navigasi bawah"
    class="pointer-events-none fixed inset-x-0 bottom-0 z-40 px-3 pb-[calc(0.75rem+env(safe-area-inset-bottom))] sm:hidden">
    <div class="pointer-events-auto mx-auto max-w-md rounded-2xl border border-gray-200 bg-white p-1.5 shadow-lg dark:border-gray-700 dark:bg-gray-800">
      <div class="grid grid-cols-5 gap-1">
        <a href="{{ route('home') }}"
          class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] transition-colors {{ request()->routeIs('home') ? 'bg-[#0B3D91] font-semibold text-white shadow-2xs dark:bg-blue-600 dark:text-white' : 'font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700/60 dark:hover:text-gray-200' }}">
          <x-heroicon-o-home class="h-5 w-5" />
          <span>Beranda</span>
        </a>
        <a href="{{ route('attendance-history') }}"
          class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] transition-colors {{ request()->routeIs('attendance-history') ? 'bg-[#0B3D91] font-semibold text-white shadow-2xs dark:bg-blue-600 dark:text-white' : 'font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700/60 dark:hover:text-gray-200' }}">
          <x-heroicon-o-clock class="h-5 w-5" />
          <span>Riwayat</span>
        </a>
        <a href="{{ route('apply-leave') }}"
          class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] transition-colors {{ request()->routeIs('apply-leave', 'leave-history') ? 'bg-[#0B3D91] font-semibold text-white shadow-2xs dark:bg-blue-600 dark:text-white' : 'font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700/60 dark:hover:text-gray-200' }}">
          <x-heroicon-o-envelope-open class="h-5 w-5" />
          <span class="whitespace-nowrap">Izin</span>
        </a>
        <a href="{{ route('logbook.sso') }}"
          class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] font-medium text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700/60 dark:hover:text-gray-200">
          <x-heroicon-o-book-open class="h-5 w-5" />
          <span class="whitespace-nowrap">Logbook</span>
        </a>
        <a href="{{ route('profile.show') }}"
          class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] transition-colors {{ request()->routeIs('profile.show') ? 'bg-[#0B3D91] font-semibold text-white shadow-2xs dark:bg-blue-600 dark:text-white' : 'font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700/60 dark:hover:text-gray-200' }}">
          <x-heroicon-o-user class="h-5 w-5" />
          <span>Profil</span>
        </a>
      </div>
    </div>
  </nav>
@else
  <div x-data="{ adminMenuOpen: false }" class="lg:hidden">
    {{-- Admin Mobile Drawer Sheet --}}
    <div x-show="adminMenuOpen" x-cloak @keydown.escape.window="adminMenuOpen = false"
      class="fixed inset-0 z-50 bg-gray-900/40 p-3 backdrop-blur-xs" @click.self="adminMenuOpen = false">
      <div
        class="mx-auto flex max-h-[calc(100dvh-5.5rem)] w-full max-w-md flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
        <div class="flex shrink-0 items-center justify-between border-b border-gray-200 px-4 py-3 dark:border-gray-700">
          <div class="min-w-0">
            <p class="truncate text-sm font-bold text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
            <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
          </div>
          <button type="button" @click="adminMenuOpen = false" aria-label="Tutup menu"
            class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300">
            <x-heroicon-o-x-mark class="h-5 w-5" />
          </button>
        </div>

        <div class="flex-1 space-y-1 overflow-y-auto px-3 py-3">
          <div class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">
            Menu Lainnya
          </div>
          <x-responsive-nav-link href="{{ route('admin.barcodes') }}" :active="request()->routeIs('admin.barcodes')">
            <span class="flex items-center gap-3"><x-heroicon-o-qr-code class="h-5 w-5 shrink-0" />Barcode</span>
          </x-responsive-nav-link>

          <div class="mt-2 border-t border-gray-100 pt-2 dark:border-gray-700"></div>
          <div class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">
            Data Master
          </div>
          <x-responsive-nav-link href="{{ route('admin.masters.division') }}" :active="request()->routeIs('admin.masters.division')">
            <span class="flex items-center gap-3"><x-heroicon-o-building-office class="h-5 w-5 shrink-0" />Divisi</span>
          </x-responsive-nav-link>
          <x-responsive-nav-link href="{{ route('admin.masters.job-title') }}" :active="request()->routeIs('admin.masters.job-title')">
            <span class="flex items-center gap-3"><x-heroicon-o-briefcase class="h-5 w-5 shrink-0" />Jabatan</span>
          </x-responsive-nav-link>
          <x-responsive-nav-link href="{{ route('admin.masters.education') }}" :active="request()->routeIs('admin.masters.education')">
            <span class="flex items-center gap-3"><x-heroicon-o-academic-cap class="h-5 w-5 shrink-0" />Pendidikan</span>
          </x-responsive-nav-link>
          <x-responsive-nav-link href="{{ route('admin.masters.shift') }}" :active="request()->routeIs('admin.masters.shift')">
            <span class="flex items-center gap-3"><x-heroicon-o-bolt class="h-5 w-5 shrink-0" />Shift</span>
          </x-responsive-nav-link>
          <x-responsive-nav-link href="{{ route('admin.masters.holiday') }}" :active="request()->routeIs('admin.masters.holiday')">
            <span class="flex items-center gap-3"><x-heroicon-o-calendar-days class="h-5 w-5 shrink-0" />Hari Libur</span>
          </x-responsive-nav-link>
          <x-responsive-nav-link href="{{ route('admin.masters.admin') }}" :active="request()->routeIs('admin.masters.admin')">
            <span class="flex items-center gap-3"><x-heroicon-o-shield-check class="h-5 w-5 shrink-0" />Manajemen Admin</span>
          </x-responsive-nav-link>

          <div class="mt-2 border-t border-gray-100 pt-2 dark:border-gray-700"></div>
          <div class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">
            Impor &amp; Ekspor
          </div>
          <x-responsive-nav-link href="{{ route('admin.import-export.users') }}" :active="request()->routeIs('admin.import-export.users')">
            <span class="flex items-center gap-3"><x-heroicon-o-arrow-down-tray class="h-5 w-5 shrink-0" />Pengguna / Admin</span>
          </x-responsive-nav-link>
          <x-responsive-nav-link href="{{ route('admin.import-export.attendances') }}" :active="request()->routeIs('admin.import-export.attendances')">
            <span class="flex items-center gap-3"><x-heroicon-o-arrow-up-tray class="h-5 w-5 shrink-0" />Absensi</span>
          </x-responsive-nav-link>

          <div class="mt-2 border-t border-gray-100 pt-2 dark:border-gray-700"></div>
          <div class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">
            Pengaturan &amp; Integrasi
          </div>
          <x-responsive-nav-link href="{{ route('admin.settings') }}" :active="request()->routeIs('admin.settings')">
            <span class="flex items-center gap-3"><x-heroicon-o-cog-6-tooth class="h-5 w-5 shrink-0" />Pengaturan Umum</span>
          </x-responsive-nav-link>
          <x-responsive-nav-link href="{{ route('admin.office-settings') }}" :active="request()->routeIs('admin.office-settings')">
            <span class="flex items-center gap-3"><x-heroicon-o-building-office-2 class="h-5 w-5 shrink-0" />Informasi Kantor</span>
          </x-responsive-nav-link>
          <x-responsive-nav-link href="{{ route('admin.pwa-settings') }}" :active="request()->routeIs('admin.pwa-settings')">
            <span class="flex items-center gap-3"><x-heroicon-o-device-phone-mobile class="h-5 w-5 shrink-0" />Pengaturan PWA</span>
          </x-responsive-nav-link>
          <x-responsive-nav-link href="{{ route('logbook.sso') }}" :active="false">
            <span class="flex items-center gap-3"><x-heroicon-o-book-open class="h-5 w-5 shrink-0" />Kelola Logbook</span>
          </x-responsive-nav-link>

          <div class="mt-2 border-t border-gray-100 pt-2 dark:border-gray-700"></div>
          <x-responsive-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
            <span class="flex items-center gap-3"><x-heroicon-o-user-circle class="h-5 w-5 shrink-0" />Profil</span>
          </x-responsive-nav-link>
        </div>
      </div>
    </div>

    {{-- Admin Floating Bottom Navigation Dock --}}
    <nav
      aria-label="Navigasi admin bawah"
      class="pointer-events-none fixed inset-x-0 bottom-0 z-40 px-3 pb-[calc(0.75rem+env(safe-area-inset-bottom))]">
      <div class="pointer-events-auto mx-auto max-w-md rounded-2xl border border-gray-200 bg-white p-1.5 shadow-lg dark:border-gray-700 dark:bg-gray-800">
        <div class="grid grid-cols-5 gap-1">
          <a href="{{ route('admin.dashboard') }}"
            class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#0B3D91] font-semibold text-white shadow-2xs dark:bg-blue-600 dark:text-white' : 'font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700/60 dark:hover:text-gray-200' }}">
            <x-heroicon-o-squares-2x2 class="h-5 w-5" />
            <span>Beranda</span>
          </a>
          <a href="{{ route('admin.attendances') }}"
            class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] transition-colors {{ request()->routeIs('admin.attendances') ? 'bg-[#0B3D91] font-semibold text-white shadow-2xs dark:bg-blue-600 dark:text-white' : 'font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700/60 dark:hover:text-gray-200' }}">
            <x-heroicon-o-clock class="h-5 w-5" />
            <span>Absensi</span>
          </a>
          <a href="{{ route('admin.employees') }}"
            class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] transition-colors {{ request()->routeIs('admin.employees') ? 'bg-[#0B3D91] font-semibold text-white shadow-2xs dark:bg-blue-600 dark:text-white' : 'font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700/60 dark:hover:text-gray-200' }}">
            <x-heroicon-o-users class="h-5 w-5" />
            <span>Pengguna</span>
          </a>
          <a href="{{ route('admin.leave-requests') }}"
            class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] transition-colors {{ request()->routeIs('admin.leave-requests') ? 'bg-[#0B3D91] font-semibold text-white shadow-2xs dark:bg-blue-600 dark:text-white' : 'font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700/60 dark:hover:text-gray-200' }}">
            <x-heroicon-o-envelope-open class="h-5 w-5" />
            <span>Izin</span>
          </a>
          <button type="button" @click="adminMenuOpen = !adminMenuOpen"
            class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-1.5 text-[11px] transition-colors"
            :class="adminMenuOpen ? 'bg-[#0B3D91] font-semibold text-white shadow-2xs dark:bg-blue-600 dark:text-white' : 'font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700/60 dark:hover:text-gray-200'">
            <x-heroicon-o-bars-3 class="h-5 w-5" />
            <span>Menu</span>
          </button>
        </div>
      </div>
    </nav>
  </div>
@endif

<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-gray-200 bg-white shadow-2xs dark:border-gray-700 dark:bg-gray-800 {{ Auth::user()->isAdmin ? 'lg:hidden' : '' }}">
  <!-- Primary Navigation Menu -->
  <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">
    <div class="flex h-14 justify-between gap-2 sm:h-16">
      <div class="flex min-w-0 items-center gap-2.5">
        <!-- Logo + App Name -->
        <a href="{{ Auth::user()->isAdmin ? route('admin.dashboard') : route('home') }}"
          class="flex min-w-0 items-center gap-2.5 rounded-lg py-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0B3D91]">
          <x-application-mark class="h-9 w-auto shrink-0 object-contain" />
          <div class="min-w-0 leading-tight">
            <span class="block truncate text-sm font-bold tracking-tight text-slate-900 dark:text-white sm:text-base">Sistem Absensi</span>
            <span class="hidden text-[10px] font-semibold tracking-wider text-slate-400 uppercase dark:text-gray-400 sm:block">BAPEKOM VIII</span>
          </div>
        </a>

        <!-- Navigation Links -->
        <div class="hidden space-x-1 sm:ms-4 sm:flex lg:ms-6 {{ Auth::user()->isAdmin ? 'lg:hidden' : '' }}">
          @if (Auth::user()->isAdmin)
            <x-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
              {{ __('Beranda') }}
            </x-nav-link>
            <x-nav-link href="{{ route('admin.barcodes') }}" :active="request()->routeIs('admin.barcodes')">
              {{ __('Barcode') }}
            </x-nav-link>
            <x-nav-link class="hidden md:inline-flex" href="{{ route('admin.attendances') }}" :active="request()->routeIs('admin.attendances')">
              {{ __('Absensi') }}
            </x-nav-link>
            <x-nav-link class="hidden md:inline-flex" href="{{ route('admin.employees') }}" :active="request()->routeIs('admin.employees')">
              {{ __('Pengguna') }}
            </x-nav-link>
            <x-nav-link class="hidden md:inline-flex" href="{{ route('admin.leave-requests') }}" :active="request()->routeIs('admin.leave-requests')">
              {{ __('Pengajuan Izin') }}
            </x-nav-link>
            <x-nav-dropdown :active="request()->routeIs('admin.masters.*')" triggerClasses="text-nowrap">
              <x-slot name="trigger">
                {{ __('Data Master') }}
                <x-heroicon-o-chevron-down class="ms-1 h-4 w-4 text-gray-400" />
              </x-slot>
              <x-slot name="content">
                <x-dropdown-link class="md:hidden" href="{{ route('admin.attendances') }}" :active="request()->routeIs('admin.attendances')">
                  <x-heroicon-o-clock class="mr-2 h-4 w-4 text-gray-400" />
                  {{ __('Absensi') }}
                </x-dropdown-link>
                <x-dropdown-link class="md:hidden" href="{{ route('admin.employees') }}" :active="request()->routeIs('admin.employees')">
                  <x-heroicon-o-users class="mr-2 h-4 w-4 text-gray-400" />
                  {{ __('Pengguna') }}
                </x-dropdown-link>
                <x-dropdown-link class="md:hidden" href="{{ route('admin.leave-requests') }}" :active="request()->routeIs('admin.leave-requests')">
                  <x-heroicon-o-envelope-open class="mr-2 h-4 w-4 text-gray-400" />
                  {{ __('Pengajuan Izin') }}
                </x-dropdown-link>
                <div class="my-1 border-t border-gray-100 dark:border-gray-700"></div>
                <x-dropdown-link href="{{ route('admin.masters.division') }}" :active="request()->routeIs('admin.masters.division')">
                  <x-heroicon-o-building-office class="mr-2 h-4 w-4 text-gray-400" />
                  {{ __('Divisi') }}
                </x-dropdown-link>
                <x-dropdown-link href="{{ route('admin.masters.job-title') }}" :active="request()->routeIs('admin.masters.job-title')">
                  <x-heroicon-o-briefcase class="mr-2 h-4 w-4 text-gray-400" />
                  {{ __('Jabatan') }}
                </x-dropdown-link>
                <x-dropdown-link href="{{ route('admin.masters.education') }}" :active="request()->routeIs('admin.masters.education')">
                  <x-heroicon-o-academic-cap class="mr-2 h-4 w-4 text-gray-400" />
                  {{ __('Pendidikan') }}
                </x-dropdown-link>
                <x-dropdown-link href="{{ route('admin.masters.shift') }}" :active="request()->routeIs('admin.masters.shift')">
                  <x-heroicon-o-bolt class="mr-2 h-4 w-4 text-gray-400" />
                  {{ __('Shift') }}
                </x-dropdown-link>
                <x-dropdown-link href="{{ route('admin.masters.holiday') }}" :active="request()->routeIs('admin.masters.holiday')">
                  <x-heroicon-o-calendar-days class="mr-2 h-4 w-4 text-gray-400" />
                  Hari Libur
                </x-dropdown-link>
                <div class="my-1 border-t border-gray-100 dark:border-gray-700"></div>
                <x-dropdown-link href="{{ route('admin.masters.admin') }}" :active="request()->routeIs('admin.masters.admin')">
                  <x-heroicon-o-shield-check class="mr-2 h-4 w-4 text-gray-400" />
                  {{ __('Admin') }}
                </x-dropdown-link>
                <x-dropdown-link href="{{ route('admin.settings') }}" :active="request()->routeIs('admin.settings')">
                  <x-heroicon-o-cog-6-tooth class="mr-2 h-4 w-4 text-gray-400" />
                  Pengaturan Umum
                </x-dropdown-link>
                <x-dropdown-link href="{{ route('admin.office-settings') }}" :active="request()->routeIs('admin.office-settings')">
                  <x-heroicon-o-building-office-2 class="mr-2 h-4 w-4 text-gray-400" />
                  Informasi Kantor
                </x-dropdown-link>
                <x-dropdown-link href="{{ route('admin.pwa-settings') }}" :active="request()->routeIs('admin.pwa-settings')">
                  <x-heroicon-o-device-phone-mobile class="mr-2 h-4 w-4 text-gray-400" />
                  Pengaturan PWA
                </x-dropdown-link>
              </x-slot>
            </x-nav-dropdown>
            <x-nav-dropdown :active="request()->routeIs('admin.import-export.*')" triggerClasses="text-nowrap">
              <x-slot name="trigger">
                {{ __('Impor & Ekspor') }}
                <x-heroicon-o-chevron-down class="ms-1 h-4 w-4 text-gray-400" />
              </x-slot>
              <x-slot name="content">
                <x-dropdown-link href="{{ route('admin.import-export.users') }}" :active="request()->routeIs('admin.import-export.users')">
                  <x-heroicon-o-arrow-down-tray class="mr-2 h-4 w-4 text-gray-400" />
                  {{ __('Pengguna') }}/{{ __('Admin') }}
                </x-dropdown-link>
                <x-dropdown-link href="{{ route('admin.import-export.attendances') }}" :active="request()->routeIs('admin.import-export.attendances')">
                  <x-heroicon-o-arrow-up-tray class="mr-2 h-4 w-4 text-gray-400" />
                  {{ __('Absensi') }}
                </x-dropdown-link>
              </x-slot>
            </x-nav-dropdown>
          @else
            <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">
              {{ __('Beranda') }}
            </x-nav-link>
          @endif
        </div>
      </div>

      <div class="flex shrink-0 items-center gap-1.5">
        <div class="hidden sm:ms-4 sm:flex sm:items-center sm:gap-2">
          <x-install-prompt compact />

          <x-theme-toggle />

          <!-- Settings Dropdown -->
          <div class="relative ms-1">
            <x-dropdown align="right" width="56">
              <x-slot name="trigger">
                @php
                  $nameParts = preg_split('/\s+/', trim(Auth::user()->name)) ?: [];
                  $initials = count($nameParts) > 1
                      ? strtoupper(substr($nameParts[0], 0, 1) . substr(end($nameParts), 0, 1))
                      : strtoupper(substr(Auth::user()->name, 0, 2));
                @endphp
                <button type="button"
                  class="flex items-center gap-2.5 rounded-lg border border-transparent px-2 py-1.5 text-left transition-colors duration-150 hover:border-slate-200 hover:bg-slate-100 focus:outline-none dark:hover:border-gray-700 dark:hover:bg-gray-700">
                  <div class="relative shrink-0">
                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                      <img class="h-8 w-8 rounded-lg object-cover shadow-xs" src="{{ Auth::user()->profile_photo_url }}"
                        alt="{{ Auth::user()->name }}" />
                    @else
                      <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#0B3D91] text-xs font-bold text-white shadow-xs dark:bg-blue-600">
                        {{ $initials }}
                      </span>
                    @endif
                    <span class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full border-2 border-white bg-emerald-500 dark:border-gray-800"></span>
                  </div>
                  <div class="hidden min-w-0 leading-tight lg:block">
                    <span class="block max-w-[140px] truncate text-xs font-semibold text-slate-900 dark:text-white">{{ Auth::user()->name }}</span>
                    <span class="block text-[11px] text-slate-500 dark:text-gray-400">{{ Auth::user()->isAdmin ? 'Admin' : 'Pengguna' }}</span>
                  </div>
                  <svg class="h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                  </svg>
                </button>
              </x-slot>

              <x-slot name="content">
                <!-- Account Management -->
                <div class="flex items-center gap-3 px-3 py-2.5">
                  @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                    <img class="h-10 w-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}"
                      alt="{{ Auth::user()->name }}" />
                  @else
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-600 text-sm font-bold text-white">
                      {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                  @endif
                  <div class="min-w-0">
                    <div class="truncate text-sm font-semibold text-gray-900 dark:text-white">{{ Auth::user()->name }}</div>
                    <div class="truncate text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</div>
                  </div>
                </div>

                <div class="my-1 border-t border-gray-100 dark:border-gray-700"></div>

                <x-dropdown-link href="{{ route('profile.show') }}">
                  {{ __('Profil') }}
                </x-dropdown-link>

                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                  <x-dropdown-link href="{{ route('api-tokens.index') }}">
                    {{ __('Token API') }}
                  </x-dropdown-link>
                @endif

                <div class="my-1 border-t border-gray-100 dark:border-gray-700"></div>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}" x-data>
                  @csrf

                  <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                    {{ __('Keluar') }}
                  </x-dropdown-link>
                </form>
              </x-slot>
            </x-dropdown>
          </div>
        </div>

        <x-install-prompt compact class="sm:hidden" />

        <x-theme-toggle class="sm:hidden" />

        @if (Auth::user()->isAdmin)
          <span class="rounded-lg border border-blue-200 bg-blue-50 px-2 py-1 text-[11px] font-semibold text-[#0B3D91] dark:border-blue-500/30 dark:bg-blue-500/15 dark:text-blue-300 sm:hidden">
            Admin
          </span>
        @endif

        <form method="POST" action="{{ route('logout') }}" x-data class="flex items-center sm:hidden">
          @csrf
          <button type="submit" aria-label="Keluar" title="Keluar"
            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 shadow-2xs transition-colors hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-rose-900/30 dark:hover:text-rose-300">
            <x-heroicon-o-arrow-right-start-on-rectangle class="h-4 w-4" />
          </button>
        </form>
      </div>
    </div>
  </div>
</nav>
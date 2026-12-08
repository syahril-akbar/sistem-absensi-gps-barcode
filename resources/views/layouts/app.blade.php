<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ $title ?? config('app.name', 'Laravel') }}</title>

  <!-- PWA -->
  @php($pwaEnabled = \App\Support\Settings::getBool('pwa.enabled'))
  <meta name="theme-color" content="{{ \App\Support\Settings::get('pwa.theme_color') }}">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="{{ \App\Support\Settings::get('pwa.short_name') }}">
  @if ($pwaEnabled)
    <link rel="manifest" href="{{ route('pwa.manifest') }}">
  @endif
  <link rel="icon" type="image/png" href="{{ asset('icons/icon-192x192.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <!-- Styles -->
  @livewireStyles

  @stack('styles')
</head>

<body class="font-sans antialiased">
  <x-banner />

  @if (Auth::user()->isAdmin)
    <div class="flex min-h-dvh flex-col bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-gray-100 lg:flex-row lg:gap-4 lg:p-4" x-data>
      @livewire('navigation-menu')

      <x-admin-sidebar />

      <div class="flex min-w-0 flex-1 flex-col pb-24 lg:pb-0">
        <!-- Page Heading -->
        @if (isset($header))
          <header class="mb-4 rounded-xl border border-gray-200 bg-white shadow-2xs dark:border-gray-700 dark:bg-gray-800">
            <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
              {{ $header }}
            </div>
          </header>
        @endif

        <!-- Page Content -->
        <main class="min-w-0 flex-1">
          {{ $slot }}
        </main>

        <x-sigsegv-core-dumped />
      </div>
    </div>
  @else
    <div class="flex min-h-dvh flex-col bg-gray-100 pb-24 text-gray-900 dark:bg-gray-900 dark:text-gray-100 sm:pb-0" x-data>
      @livewire('navigation-menu')

      <!-- Page Heading -->
      @if (isset($header))
        <header class="border-b border-gray-200 bg-white shadow-2xs dark:border-gray-700 dark:bg-gray-800">
          <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
            {{ $header }}
          </div>
        </header>
      @endif

      <!-- Page Content -->
      <main class="min-w-0 flex-1">
        {{ $slot }}
      </main>

      <x-sigsegv-core-dumped />
    </div>
  @endif

  <x-bottom-navigation />

  @auth
    @if (Auth::user()->is_user && !request()->routeIs('profile.show'))
      <livewire:complete-profile-modal-component />
    @endif
  @endauth

  @stack('modals')

  @livewireScripts

  @if ($pwaEnabled)
    <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
          navigator.serviceWorker.register('{{ asset('sw.js') }}');
        });

        document.addEventListener('submit', async (event) => {
          const form = event.target;
          if (!form || !form.action || !form.action.endsWith('/logout')) return;
          try {
            const reg = await navigator.serviceWorker.getRegistration();
            const sub = reg ? await reg.pushManager.getSubscription() : null;
            if (sub) {
              const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
              fetch('{{ route('push-subscriptions.destroy') }}', {
                method: 'DELETE',
                keepalive: true,
                headers: {
                  'Content-Type': 'application/json',
                  'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ endpoint: sub.endpoint }),
              });
              sub.unsubscribe().catch(() => {});
            }
          } catch (_) {}
        });
      }
    </script>
  @endif

  @stack('scripts')
</body>

</html>

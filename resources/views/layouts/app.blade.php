<!DOCTYPE html>
<html lang="ta">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#1D9E75">
    <meta name="description" content="AS Maligai – Fresh groceries & daily needs from Uthangal, Cuddalore. WhatsApp-la order pannunga!">
    <meta name="mobile-web-app-capable" content="yes">

    {{-- iOS PWA --}}
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="AS Maligai">
    <link rel="apple-touch-icon" href="/icons/icon-180.png">

    {{-- Splash screens for common iPhones --}}
    <meta name="apple-mobile-web-app-status-bar-style" content="default">

    {{-- Open Graph (WhatsApp share preview) --}}
    <meta property="og:title"       content="AS Maligai - Ungal Veettu Kadai">
    <meta property="og:description" content="Fresh items, best price. Uthangal-la home delivery available!">
    <meta property="og:type"        content="website">
    <meta property="og:image"       content="/icons/icon-512.png">

    <title>AS Maligai - Ungal Veettu Kadai</title>

    <link rel="manifest" href="/manifest.json">
    <link rel="icon"     href="/icons/icon-192.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- Alpine wishlist store --}}
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('wishlist', {
                items: JSON.parse(localStorage.getItem('as_wishlist') || '[]'),
                toggle(id) {
                    const i = this.items.indexOf(id);
                    i === -1 ? this.items.push(id) : this.items.splice(i, 1);
                    localStorage.setItem('as_wishlist', JSON.stringify(this.items));
                },
                has(id)    { return this.items.includes(id); },
                get count(){ return this.items.length; },
            });

            // PWA install prompt store
            Alpine.store('pwa', {
                deferredPrompt: null,
                showBanner:     false,
                isInstalled:    window.matchMedia('(display-mode: standalone)').matches,
                install() {
                    if (!this.deferredPrompt) return;
                    this.deferredPrompt.prompt();
                    this.deferredPrompt.userChoice.then(() => {
                        this.deferredPrompt = null;
                        this.showBanner     = false;
                    });
                },
                dismiss() {
                    this.showBanner = false;
                    sessionStorage.setItem('pwa_dismissed', '1');
                },
            });
        });

        // Capture install prompt
        window.addEventListener('beforeinstallprompt', e => {
            e.preventDefault();
            document.addEventListener('alpine:init', () => {}, { once: true });
            // Wait for Alpine to boot then set
            const set = () => {
                if (window.Alpine?.store) {
                    const pwa = Alpine.store('pwa');
                    if (!pwa.isInstalled && !sessionStorage.getItem('pwa_dismissed')) {
                        pwa.deferredPrompt = e;
                        setTimeout(() => { pwa.showBanner = true; }, 2000);
                    }
                } else {
                    setTimeout(set, 100);
                }
            };
            set();
        });
    </script>
</head>
<body class="bg-brand-bg font-sans antialiased">

    <div class="relative mx-auto w-full max-w-[430px] min-h-screen bg-brand-bg overflow-x-hidden"
         x-data>

        @include('components.navbar')

        <main class="pt-[52px] pb-20">
            @yield('content')
        </main>

        @include('components.bottom-nav')

        {{-- ── PWA Install Banner ──────────────────── --}}
        <div x-show="$store.pwa.showBanner && !$store.pwa.isInstalled"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full opacity-0"
             x-transition:enter-end="translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0 opacity-100"
             x-transition:leave-end="translate-y-full opacity-0"
             class="fixed bottom-[72px] left-1/2 -translate-x-1/2 w-[calc(100%-32px)] max-w-[398px]
                    bg-white rounded-2xl shadow-xl border border-gray-100 p-4 z-50"
             style="display:none;">
            <div class="flex items-center gap-3">
                <img src="/icons/icon-192.png" alt="AS Maligai"
                     class="w-14 h-14 rounded-2xl shadow-sm flex-shrink-0"
                     onerror="this.style.display='none'">
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-gray-800 text-sm leading-tight">App-a install pannunga! 📲</p>
                    <p class="text-gray-500 text-xs mt-0.5 leading-snug">
                        Home screen-la shortcut. Fast, offline-um varum!
                    </p>
                </div>
                <button @click="$store.pwa.dismiss()"
                        class="text-gray-300 hover:text-gray-500 flex-shrink-0 p-1">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
            <div class="flex gap-2 mt-3">
                <button @click="$store.pwa.dismiss()"
                        class="flex-1 h-9 rounded-xl border border-gray-200 text-sm text-gray-500 font-medium">
                    Ippo Vendam
                </button>
                <button @click="$store.pwa.install()"
                        class="flex-1 h-9 rounded-xl bg-primary text-white text-sm font-bold">
                    Install Pannunga ✓
                </button>
            </div>
        </div>

    </div>

    @livewireScripts
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Register Service Worker --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('SW registered:', reg.scope))
                    .catch(err => console.log('SW failed:', err));
            });
        }
    </script>
</body>
</html>

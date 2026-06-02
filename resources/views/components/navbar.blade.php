@php $route = request()->route()?->getName() ?? 'home'; @endphp

<div x-data="{ open: false }">

{{-- ── TOP NAV BAR ─────────────────────────── --}}
<header class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-[430px] z-50 bg-primary-dark shadow-md">
    <div class="flex items-center justify-between px-4 h-[52px]">

        {{-- Hamburger --}}
        <button @click="open = true"
                class="flex flex-col gap-[5px] p-1 active:opacity-70 transition-opacity"
                aria-label="Open menu">
            <span class="block w-5 h-0.5 bg-white rounded-full"></span>
            <span class="block w-5 h-0.5 bg-white rounded-full"></span>
            <span class="block w-5 h-0.5 bg-white rounded-full"></span>
        </button>

        {{-- Logo --}}
        <a href="/" class="text-white font-extrabold text-xl tracking-tight">AS Maligai</a>

        {{-- Icons --}}
        <div class="flex items-center gap-4">
            <a href="/products" aria-label="Search">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <circle cx="11" cy="11" r="8" stroke="white" stroke-width="2"/>
                    <path d="M21 21l-4.35-4.35" stroke="white" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </a>
            <a href="/wishlist" aria-label="Wishlist" class="relative">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                    <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"
                          stroke="white" stroke-width="2" stroke-linejoin="round"
                          :fill="$store.wishlist.count > 0 ? 'white' : 'none'"/>
                </svg>
                <span x-show="$store.wishlist.count > 0" x-text="$store.wishlist.count"
                      class="absolute -top-1.5 -right-1.5 bg-red-500 text-white text-[9px] font-extrabold
                             w-4 h-4 rounded-full flex items-center justify-center leading-none">
                </span>
            </a>
        </div>

    </div>
</header>

{{-- ── BACKDROP ─────────────────────────────── --}}
<div x-show="open"
     x-transition:enter="transition duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="open = false"
     class="fixed inset-0 bg-black/50 z-[60]"
     style="display:none;">
</div>

{{-- ── SLIDE-OUT DRAWER ─────────────────────── --}}
<div x-show="open"
     x-transition:enter="transition ease-out duration-250"
     x-transition:enter-start="-translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="-translate-x-full"
     class="fixed top-0 left-0 h-full w-[280px] bg-white z-[70] shadow-2xl flex flex-col overflow-y-auto"
     style="display:none;">

    {{-- Header --}}
    <div class="bg-primary-dark px-5 pt-10 pb-6">
        <div class="flex items-start justify-between mb-4">
            <div>
                <p class="text-white font-extrabold text-xl leading-tight">AS Maligai</p>
                <p class="text-white/70 text-xs mt-0.5">Ungal Veettu Kadai 🏪</p>
            </div>
            <button @click="open = false"
                    class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center active:bg-white/30">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6l12 12" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
        <div class="flex items-center gap-2 bg-white/10 rounded-xl px-3 py-2">
            <span class="w-2 h-2 bg-green-400 rounded-full flex-shrink-0 animate-pulse"></span>
            <span class="text-white/90 text-xs font-medium">Open Now · 7AM – 9PM</span>
        </div>
    </div>

    {{-- Navigation --}}
    <div class="px-4 py-4 flex-1">
        <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider mb-2 px-2">Menu</p>

        @foreach([
            ['href'=>'/',          'name'=>'home',     'label'=>'Home',      'emoji'=>'🏠'],
            ['href'=>'/products',  'name'=>'products', 'label'=>'Products',  'emoji'=>'🛒'],
            ['href'=>'/offers',    'name'=>'offers',   'label'=>'Offers',    'emoji'=>'🎉'],
            ['href'=>'/wishlist',  'name'=>'wishlist', 'label'=>'Favourites','emoji'=>'❤️'],
            ['href'=>'/contact',   'name'=>'contact',  'label'=>'Contact',   'emoji'=>'📞'],
        ] as $item)
        <a href="{{ $item['href'] }}" @click="open = false"
           class="flex items-center gap-3 px-3 py-3 rounded-2xl mb-1 transition-colors
                  {{ $route === $item['name'] ? 'bg-surface-green text-primary font-bold' : 'text-gray-700 hover:bg-gray-50' }}">
            <span class="text-xl w-8 text-center">{{ $item['emoji'] }}</span>
            <span class="text-[15px] {{ $route === $item['name'] ? 'font-bold text-primary' : 'font-medium' }}">
                {{ $item['label'] }}
            </span>
            @if($route === $item['name'])
            <span class="ml-auto w-1.5 h-5 bg-primary rounded-full"></span>
            @endif
        </a>
        @endforeach

        {{-- Categories section --}}
        <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider mb-2 px-2 mt-4">Categories</p>
        @foreach([
            ['label'=>'Paal/Thavir','emoji'=>'🥛','cat'=>'Paal%2FThavir'],
            ['label'=>'Pulses',     'emoji'=>'🌾','cat'=>'Pulses'],
            ['label'=>'Masala',     'emoji'=>'🌶️','cat'=>'Masala'],
            ['label'=>'Oil',        'emoji'=>'🫙','cat'=>'Oil'],
            ['label'=>'Biscuits',   'emoji'=>'🍪','cat'=>'Biscuits'],
            ['label'=>'Sweets',     'emoji'=>'🍬','cat'=>'Sweets'],
            ['label'=>'Soap',       'emoji'=>'🧼','cat'=>'Soap'],
            ['label'=>'Daily Needs','emoji'=>'🛒','cat'=>'Daily+Needs'],
        ] as $c)
        <a href="/products?cat={{ $c['cat'] }}" @click="open = false"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-0.5 text-gray-600 hover:bg-gray-50 transition-colors">
            <span class="text-lg w-8 text-center">{{ $c['emoji'] }}</span>
            <span class="text-[13px] font-medium">{{ $c['label'] }}</span>
        </a>
        @endforeach
    </div>

    {{-- Shop info footer --}}
    <div class="border-t border-gray-100 px-5 py-4 bg-gray-50">
        <p class="text-[11px] text-gray-500 font-semibold mb-2">📍 Namma Kadai</p>
        <p class="text-[11px] text-gray-500 leading-relaxed mb-3">
            294, East Street, Uthangal,<br>Cuddalore – 607804
        </p>
        <div class="flex gap-2">
            <a href="tel:+919999999999"
               class="flex-1 flex items-center justify-center gap-1.5 bg-primary text-white
                      text-[12px] font-bold rounded-xl h-9">
                📞 Call
            </a>
            <a href="https://wa.me/919999999999?text=Vanakkam!"
               class="flex-1 flex items-center justify-center gap-1.5 bg-[#25D366] text-white
                      text-[12px] font-bold rounded-xl h-9">
                💬 WhatsApp
            </a>
        </div>
    </div>

</div>

</div>

<header class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-[430px] z-50 bg-primary-dark shadow-md"
        x-data>
    <div class="flex items-center justify-between px-4 h-[52px]">

        {{-- Hamburger --}}
        <button class="flex flex-col gap-[5px] p-1" aria-label="Menu">
            <span class="block w-5 h-0.5 bg-white rounded-full"></span>
            <span class="block w-5 h-0.5 bg-white rounded-full"></span>
            <span class="block w-5 h-0.5 bg-white rounded-full"></span>
        </button>

        {{-- Logo --}}
        <span class="text-white font-extrabold text-xl tracking-tight">AS Maligai</span>

        {{-- Icons --}}
        <div class="flex items-center gap-4">

            {{-- Search --}}
            <a href="/products" aria-label="Search">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <circle cx="11" cy="11" r="8" stroke="white" stroke-width="2"/>
                    <path d="M21 21l-4.35-4.35" stroke="white" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </a>

            {{-- Wishlist heart with badge --}}
            <a href="/wishlist" aria-label="Wishlist" class="relative">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                    <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"
                          stroke="white" stroke-width="2" stroke-linejoin="round"
                          :fill="$store.wishlist.count > 0 ? 'white' : 'none'"/>
                </svg>
                <span x-show="$store.wishlist.count > 0"
                      x-text="$store.wishlist.count"
                      class="absolute -top-1.5 -right-1.5 bg-red-500 text-white text-[9px] font-extrabold
                             w-4 h-4 rounded-full flex items-center justify-center leading-none">
                </span>
            </a>

        </div>
    </div>
</header>

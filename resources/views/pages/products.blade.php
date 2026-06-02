@extends('layouts.app')

@section('content')

{{-- Pass PHP product array to Alpine as JSON --}}
<div x-data="{
        search: '',
        cat: '{{ request('cat', 'All') }}',
        products: {{ json_encode(array_values($products)) }},
        get filtered() {
            return this.products.filter(p => {
                const q = this.search.toLowerCase();
                const matchSearch = q === '' || p.name.toLowerCase().includes(q) || p.brand.toLowerCase().includes(q);
                const matchCat    = this.cat === 'All' || p.cat === this.cat;
                return matchSearch && matchCat;
            });
        }
     }">

    {{-- Sticky search --}}
    <div class="px-4 pt-4 pb-3 bg-white shadow-sm sticky top-[52px] z-40">
        <div class="flex items-center gap-3 bg-gray-100 rounded-2xl px-4 h-11">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="shrink-0 text-gray-400">
                <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
                <path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <input type="text" x-model="search"
                   placeholder="Enna vendanum? Search pannunga..."
                   class="bg-transparent text-sm text-gray-700 placeholder-gray-400 flex-1 outline-none">
            <button x-show="search !== ''" @click="search = ''" class="text-gray-400">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Category tabs --}}
    <div class="flex gap-2 overflow-x-auto px-4 py-3 scrollbar-hide bg-white border-b border-gray-100">
        @foreach($categories as $c)
        <button @click="cat = '{{ $c }}'"
                class="flex-shrink-0 px-4 py-1.5 rounded-full text-sm font-semibold whitespace-nowrap transition-colors"
                :class="cat === '{{ $c }}' ? 'bg-primary text-white' : 'bg-gray-100 text-brand-muted'">
            {{ $c }}
        </button>
        @endforeach
    </div>

    {{-- Count --}}
    <div class="px-4 pt-3 pb-1">
        <p class="text-xs text-gray-400 font-medium"><span x-text="filtered.length"></span> items kaanom</p>
    </div>

    {{-- Grid --}}
    <div class="px-4 pb-6">
        <div x-show="filtered.length === 0" class="flex flex-col items-center justify-center py-16 text-center">
            <span class="text-5xl mb-3">🔍</span>
            <p class="text-gray-700 font-semibold text-base mb-1">Illai!</p>
            <p class="text-gray-400 text-sm">Vera keyword try pannunga.</p>
        </div>

        <div x-show="filtered.length > 0" class="grid grid-cols-2 gap-3">
            <template x-for="p in filtered" :key="p.id">
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm"
                     x-data="{ wished: $store.wishlist.has(p.id) }"
                     x-init="$watch('$store.wishlist.items', () => { wished = $store.wishlist.has(p.id) })">

                    <a :href="`/products/${p.id}`" class="block relative bg-gray-50 h-[120px]">
                        <img :src="p.img_sm" :alt="p.name" class="w-full h-full object-cover">
                        <span x-show="p.badge !== ''" x-text="p.badge"
                              class="absolute bottom-2 left-2 text-[9px] font-bold px-2 py-0.5 rounded-full leading-tight"
                              :class="p.bc"></span>
                        <button @click.prevent="$store.wishlist.toggle(p.id); wished = !wished"
                                class="absolute top-2 right-2 w-7 h-7 bg-white rounded-full shadow
                                       flex items-center justify-center active:scale-90 transition-transform">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none">
                                <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"
                                      stroke="#1D9E75" stroke-width="2" stroke-linejoin="round"
                                      :fill="wished ? '#1D9E75' : 'none'"/>
                            </svg>
                        </button>
                    </a>

                    <div class="p-3">
                        <p class="text-[11px] text-brand-muted font-medium" x-text="p.brand"></p>
                        <a :href="`/products/${p.id}`"
                           class="block text-[13px] font-bold text-primary-deeper mt-0.5 mb-2 leading-tight">
                            <span x-text="p.name"></span>
                            <span class="text-[11px] font-normal text-gray-400" x-text="' '+p.unit"></span>
                        </a>
                        <div class="flex items-center justify-between">
                            <span class="text-[18px] font-extrabold text-primary-deeper">₹<span x-text="p.price"></span></span>
                            <a :href="`https://wa.me/919999999999?text=${encodeURIComponent('Vanakkam! Enakku '+p.name+' ('+p.unit+') - ₹'+p.price+' order pannum.')}`"
                               class="w-8 h-8 bg-primary rounded-full flex items-center justify-center shadow-sm active:scale-90 transition-transform">
                                <svg width="13" height="13" viewBox="0 0 14 14" fill="none">
                                    <path d="M7 1v12M1 7h12" stroke="white" stroke-width="2.2" stroke-linecap="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

</div>
@endsection

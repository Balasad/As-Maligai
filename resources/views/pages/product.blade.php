@extends('layouts.app')

@section('content')

<div x-data="{ wished: $store.wishlist.has('{{ $product['id'] }}') }"
     x-init="$watch('$store.wishlist.items', () => { wished = $store.wishlist.has('{{ $product['id'] }}') })">

    {{-- ── HERO IMAGE ───────────────────────── --}}
    <div class="relative w-full h-72 bg-gray-100 overflow-hidden">
        <img src="{{ $product['img'] }}" alt="{{ $product['name'] }}"
             class="w-full h-full object-cover">

        {{-- Gradient overlay at bottom --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>

        {{-- Back button --}}
        <a href="{{ url()->previous() === url()->current() ? '/products' : url()->previous() }}"
           class="absolute top-4 left-4 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full
                  flex items-center justify-center shadow-md">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                <path d="M19 12H5M12 19l-7-7 7-7" stroke="#085041" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>

        {{-- Wishlist button --}}
        <button @click="$store.wishlist.toggle('{{ $product['id'] }}'); wished = !wished"
                class="absolute top-4 right-4 w-10 h-10 bg-white/90 backdrop-blur-sm rounded-full
                       flex items-center justify-center shadow-md transition-transform active:scale-90">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"
                      stroke="#1D9E75" stroke-width="2" stroke-linejoin="round"
                      :fill="wished ? '#1D9E75' : 'none'"/>
            </svg>
        </button>

        {{-- Badge --}}
        @if($product['badge'])
        <span class="absolute bottom-4 left-4 {{ $product['bc'] }} text-[11px] font-bold px-3 py-1 rounded-full">
            {{ $product['badge'] }}
        </span>
        @endif
    </div>

    {{-- ── PRODUCT INFO CARD ────────────────── --}}
    <div class="bg-white rounded-t-[2rem] -mt-5 relative px-5 pt-6 pb-4">

        {{-- Brand + Share --}}
        <div class="flex items-center justify-between mb-1">
            <span class="text-sm text-brand-muted font-semibold">{{ $product['brand'] }}</span>
            <a href="https://wa.me/?text={{ urlencode('AS Maligai-la irukku: ' . $product['name'] . ' (' . $product['unit'] . ') - ₹' . $product['price'] . ' 🛒 http://127.0.0.1:8000/products/' . $product['id']) }}"
               class="flex items-center gap-1.5 text-primary text-xs font-semibold">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                    <circle cx="18" cy="5" r="3" stroke="currentColor" stroke-width="2"/>
                    <circle cx="6" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                    <circle cx="18" cy="19" r="3" stroke="currentColor" stroke-width="2"/>
                    <line x1="8.59" y1="13.51" x2="15.42" y2="17.49" stroke="currentColor" stroke-width="2"/>
                    <line x1="15.41" y1="6.51" x2="8.59" y2="10.49" stroke="currentColor" stroke-width="2"/>
                </svg>
                Share
            </a>
        </div>

        {{-- Name + Unit --}}
        <h1 class="text-primary-deeper font-extrabold text-xl leading-tight mb-1">
            {{ $product['name'] }}
            <span class="text-sm font-normal text-gray-400 ml-1">{{ $product['unit'] }}</span>
        </h1>

        {{-- Price --}}
        <div class="flex items-baseline gap-2 mb-4">
            <span class="text-3xl font-extrabold text-primary-deeper">₹{{ $product['price'] }}</span>
            <span class="text-sm text-gray-400">per {{ $product['unit'] }}</span>
        </div>

        {{-- Description --}}
        <div class="mb-5">
            <h2 class="text-sm font-bold text-gray-700 mb-1.5">About this item</h2>
            <p class="text-sm text-brand-muted leading-relaxed">{{ $product['desc'] }}</p>
        </div>

        {{-- Product details table --}}
        <div class="mb-6">
            <h2 class="text-sm font-bold text-gray-700 mb-2">Product Details</h2>
            <div class="bg-gray-50 rounded-2xl overflow-hidden divide-y divide-gray-100">
                @foreach($product['details'] as $key => $val)
                <div class="flex items-center justify-between px-4 py-2.5">
                    <span class="text-xs text-gray-400 font-medium">{{ $key }}</span>
                    <span class="text-xs text-gray-700 font-semibold">{{ $val }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Availability indicator --}}
        <div class="flex items-center gap-2 mb-6 bg-surface-green rounded-xl px-4 py-3">
            @if(str_contains($product['badge'], 'Low Stock'))
                <span class="w-2 h-2 rounded-full bg-orange-400 flex-shrink-0"></span>
                <span class="text-xs text-orange-700 font-semibold">Kammi stock irukku — viraivu-la order pannunga!</span>
            @else
                <span class="w-2 h-2 rounded-full bg-primary flex-shrink-0"></span>
                <span class="text-xs text-primary-deeper font-semibold">Stock-la irukku — ready to deliver!</span>
            @endif
        </div>

        {{-- Related products --}}
        @if(count($related) > 0)
        <div class="mb-32">
            <h2 class="text-sm font-bold text-gray-700 mb-3">Ithoda similar items</h2>
            <div class="flex gap-3 overflow-x-auto scrollbar-hide pb-1">
                @foreach($related as $r)
                <a href="/products/{{ $r['id'] }}"
                   class="flex-shrink-0 w-36 bg-gray-50 rounded-2xl overflow-hidden shadow-sm">
                    <div class="h-24 overflow-hidden">
                        <img src="{{ $r['img_sm'] }}" alt="{{ $r['name'] }}"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-2.5">
                        <p class="text-[11px] text-brand-muted">{{ $r['brand'] }}</p>
                        <p class="text-[12px] font-bold text-primary-deeper leading-tight mt-0.5">{{ $r['name'] }}</p>
                        <p class="text-[13px] font-extrabold text-primary mt-1">₹{{ $r['price'] }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>

</div>

{{-- ── STICKY BOTTOM ORDER BAR ──────────────── --}}
<div class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[430px] z-50
            bg-white border-t border-gray-100 px-4 py-3 pb-5">
    <div class="flex gap-3">

        {{-- Wishlist toggle --}}
        <button @click="$store.wishlist.toggle('{{ $product['id'] }}'); wished = !wished"
                class="w-12 h-12 rounded-2xl border-2 flex items-center justify-center flex-shrink-0 transition-colors"
                :class="wished ? 'border-primary bg-surface-green' : 'border-gray-200 bg-white'">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"
                      stroke="#1D9E75" stroke-width="2" stroke-linejoin="round"
                      :fill="wished ? '#1D9E75' : 'none'"/>
            </svg>
        </button>

        {{-- WhatsApp Order --}}
        <a href="https://wa.me/919999999999?text={{ urlencode('Vanakkam! Enakku ' . $product['name'] . ' (' . $product['unit'] . ') - ₹' . $product['price'] . ' order pannum. Please confirm pannunga 🙏') }}"
           class="flex-1 h-12 bg-primary rounded-2xl flex items-center justify-center gap-2.5 shadow-sm">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="white"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            <span class="text-white font-bold text-[15px]">WhatsApp-la Order Pannunga</span>
        </a>

    </div>
</div>

@endsection

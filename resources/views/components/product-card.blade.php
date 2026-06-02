@php
    $isLoose = ($p['price_type'] ?? 'fixed') === 'loose';
    $isMulti = ($p['price_type'] ?? 'fixed') === 'multi';
    $isAsk   = ($p['price_type'] ?? 'fixed') === 'ask' || empty($p['price']);

    if ($isAsk) {
        $waText = 'Vanakkam! ' . $p['name'] . ' rate enna? Evvalavu kidaikkum?';
    } elseif ($isLoose) {
        $waText = 'Vanakkam! Enakku ' . $p['name'] . ' venum (' . $p['unit'] . '). Rate confirm pannunga.';
    } elseif ($isMulti) {
        $waText = 'Vanakkam! Enakku ' . $p['name'] . ' (' . $p['unit'] . ') venum. Evvalavu pack venum sollunga.';
    } else {
        $waText = 'Vanakkam! Enakku ' . $p['name'] . ' (' . $p['unit'] . ') - ₹' . $p['price'] . ' order pannum.';
    }
@endphp

<div class="bg-white rounded-3xl overflow-hidden shadow-sm"
     x-data="{ wished: $store.wishlist.has('{{ $p['id'] }}') }"
     x-init="$watch('$store.wishlist.items', () => { wished = $store.wishlist.has('{{ $p['id'] }}') })">

    <a href="/products/{{ $p['id'] }}" class="block relative bg-gray-50 h-[120px]">
        <img src="{{ $p['img_sm'] }}" alt="{{ $p['name'] }}" class="w-full h-full object-cover"
             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
        {{-- Fallback placeholder --}}
        <div class="absolute inset-0 hidden items-center justify-center flex-col gap-1 bg-gradient-to-br from-gray-50 to-gray-100">
            <span class="text-3xl">
                @php
                    $catEmoji = ['Paal/Thavir'=>'🥛','Pulses'=>'🌾','Masala'=>'🌶️','Oil'=>'🫙','Biscuits'=>'🍪','Rusk'=>'🍞','Sweets'=>'🍬','Soap'=>'🧼','Daily Needs'=>'🛒'];
                    echo $catEmoji[$p['cat']] ?? '🛍️';
                @endphp
            </span>
            <span class="text-[9px] text-gray-400 font-medium text-center px-1 leading-tight">{{ $p['brand'] }}</span>
        </div>

        @if($p['badge'])
        <span class="absolute bottom-2 left-2 {{ $p['bc'] }} text-[9px] font-bold px-2 py-0.5 rounded-full leading-tight">
            {{ $p['badge'] }}
        </span>
        @endif

        <button @click.prevent="$store.wishlist.toggle('{{ $p['id'] }}'); wished = !wished"
                class="absolute top-2 right-2 w-7 h-7 bg-white rounded-full shadow
                       flex items-center justify-center transition-transform active:scale-90">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none">
                <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"
                      stroke="#1D9E75" stroke-width="2" stroke-linejoin="round"
                      :fill="wished ? '#1D9E75' : 'none'"/>
            </svg>
        </button>
    </a>

    <div class="p-3">
        <p class="text-[11px] text-brand-muted font-medium">{{ $p['brand'] }}</p>
        <a href="/products/{{ $p['id'] }}"
           class="block text-[13px] font-bold text-primary-deeper mt-0.5 mb-2 leading-tight">
            {{ $p['name'] }}
            <span class="text-[11px] font-normal text-gray-400">{{ $p['unit'] }}</span>
        </a>
        <div class="flex items-center justify-between">

            {{-- Price display --}}
            @if($isAsk)
                <span class="text-[12px] font-semibold text-gray-400 italic">Rate kelunga</span>
            @elseif($isLoose)
                <div>
                    <span class="text-[15px] font-extrabold text-purple-600">₹{{ $p['price'] }}</span>
                    <span class="text-[10px] text-gray-400 block leading-none">{{ $p['unit'] }}</span>
                </div>
            @elseif($isMulti)
                <span class="text-[13px] font-extrabold text-blue-600">{{ $p['unit'] }}</span>
            @else
                <span class="text-[18px] font-extrabold text-primary-deeper">₹{{ $p['price'] }}</span>
            @endif

            {{-- WhatsApp order button --}}
            <a href="https://wa.me/919999999999?text={{ urlencode($waText) }}"
               class="w-8 h-8 {{ $isAsk ? 'bg-[#25D366]' : 'bg-primary' }} rounded-full
                      flex items-center justify-center shadow-sm active:scale-90 transition-transform">
                @if($isAsk)
                <svg width="13" height="13" viewBox="0 0 24 24" fill="white"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                @else
                <svg width="13" height="13" viewBox="0 0 14 14" fill="none">
                    <path d="M7 1v12M1 7h12" stroke="white" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
                @endif
            </a>
        </div>
    </div>
</div>

@extends('layouts.app')

@section('content')

@php
// Group products by category
$grouped = collect($products)->groupBy('cat');

$catMeta = [
    'Paal/Thavir' => ['emoji' => '🥛', 'color' => 'bg-blue-50',   'text' => 'text-blue-600'],
    'Pulses'      => ['emoji' => '🌾', 'color' => 'bg-green-50',  'text' => 'text-green-700'],
    'Masala'      => ['emoji' => '🌶️', 'color' => 'bg-orange-50', 'text' => 'text-orange-600'],
    'Oil'         => ['emoji' => '🫙', 'color' => 'bg-yellow-50', 'text' => 'text-yellow-700'],
    'Biscuits'    => ['emoji' => '🍪', 'color' => 'bg-amber-50',  'text' => 'text-amber-700'],
    'Rusk'        => ['emoji' => '🍞', 'color' => 'bg-orange-50', 'text' => 'text-orange-700'],
    'Sweets'      => ['emoji' => '🍬', 'color' => 'bg-pink-50',   'text' => 'text-pink-600'],
    'Soap'        => ['emoji' => '🧼', 'color' => 'bg-purple-50', 'text' => 'text-purple-600'],
    'Daily Needs' => ['emoji' => '🛒', 'color' => 'bg-teal-50',   'text' => 'text-teal-700'],
];
@endphp

{{-- ── HERO ─────────────────────────────────── --}}
<section class="bg-primary-dark px-4 pt-5 pb-14 rounded-b-5xl">
    <h1 class="text-white font-extrabold text-2xl mb-1">Ungal Veettu Kadai 🏪</h1>
    <p class="text-white/85 text-sm mb-5">Fresh items, best price. Inikkey order pannunga!</p>
    <a href="https://wa.me/919999999999?text=Vanakkam!+Order+pannum."
       class="flex items-center justify-center gap-3 bg-white rounded-full h-[52px] w-full shadow-md">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="#25D366"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        <span class="text-primary-dark font-bold text-[15px]">WhatsApp-la Order Pannunga</span>
    </a>
</section>

{{-- ── CATEGORY QUICK JUMP ──────────────────── --}}
<section class="px-4 -mt-6 mb-5">
    <div class="grid grid-cols-4 gap-2.5">
        @foreach($catMeta as $catName => $meta)
        @if($grouped->has($catName))
        <a href="#cat-{{ Str::slug($catName) }}"
           class="bg-white rounded-2xl flex flex-col items-center justify-center py-2.5 px-1 shadow-sm active:scale-95 transition-transform">
            <div class="w-10 h-10 rounded-full {{ $meta['color'] }} flex items-center justify-center mb-1 text-xl">
                {{ $meta['emoji'] }}
            </div>
            <span class="text-[9px] text-gray-700 font-semibold text-center leading-tight">{{ $catName }}</span>
        </a>
        @endif
        @endforeach
    </div>
</section>

{{-- ── AUTO-SCROLL OFFER BANNER ─────────────── --}}
<section class="mb-6"
         x-data="{ current:0, init(){ setInterval(()=>{ this.current=(this.current+1)%2 },3500) } }">
    <div class="flex items-center justify-between px-4 mb-3">
        <h2 class="text-primary font-bold text-base">Iniku Special Offer!</h2>
        <a href="/offers" class="text-primary text-sm font-medium">Ellathaiyum Paaru →</a>
    </div>
    <div class="relative overflow-hidden px-4">
        <div class="flex gap-4 transition-transform duration-500"
             :style="`transform:translateX(calc(-${current}*(265px + 16px)))`">
            @foreach([
                ['title'=>'Fresh Pachai Karigari','sub'=>'₹500 mela order pannunga','badge'=>'20% OFF','from'=>'#0F6E50','to'=>'#085041','img'=>'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=560&h=320&fit=crop&q=80'],
                ['title'=>'Namma Kadai Special Paruppu','sub'=>'Super Savings Pack','badge'=>'COMBO PACK','from'=>'#085041','to'=>'#054034','img'=>'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=560&h=320&fit=crop&q=80'],
            ] as $offer)
            <div class="flex-shrink-0 w-[265px] h-[155px] rounded-[28px] overflow-hidden relative"
                 style="background:linear-gradient(135deg,{{ $offer['from'] }},{{ $offer['to'] }});">
                <img src="{{ $offer['img'] }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-30">
                <div class="absolute inset-0 p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="inline-block bg-yellow-400 text-primary-deeper text-[10px] font-extrabold px-2.5 py-0.5 rounded-full">{{ $offer['badge'] }}</span>
                        <a href="https://wa.me/?text={{ urlencode('AS Maligai Deal: '.$offer['title'].' - '.$offer['sub']) }}"
                           class="w-7 h-7 bg-white/20 rounded-full flex items-center justify-center">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"><circle cx="18" cy="5" r="3" stroke="white" stroke-width="2"/><circle cx="6" cy="12" r="3" stroke="white" stroke-width="2"/><circle cx="18" cy="19" r="3" stroke="white" stroke-width="2"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49" stroke="white" stroke-width="2"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49" stroke="white" stroke-width="2"/></svg>
                        </a>
                    </div>
                    <div>
                        <p class="text-white font-bold text-[15px] leading-tight mb-1">{{ $offer['title'] }}</p>
                        <p class="text-white/75 text-xs">{{ $offer['sub'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="flex justify-center gap-1.5 mt-3">
            @foreach([0,1] as $i)
            <button @click="current={{ $i }}" class="h-1.5 rounded-full transition-all duration-300"
                    :class="current==={{ $i }} ? 'w-5 bg-primary' : 'w-1.5 bg-gray-300'"></button>
            @endforeach
        </div>
    </div>
</section>

{{-- ── PRODUCTS BY CATEGORY ─────────────────── --}}
@foreach($catMeta as $catName => $meta)
@if($grouped->has($catName))
@php $catProducts = $grouped[$catName]; @endphp

<section id="cat-{{ Str::slug($catName) }}" class="mb-7">

    {{-- Section header --}}
    <div class="flex items-center justify-between px-4 mb-3">
        <div class="flex items-center gap-2">
            <span class="text-xl">{{ $meta['emoji'] }}</span>
            <h2 class="text-primary-deeper font-bold text-[15px]">{{ $catName }}</h2>
            <span class="text-[11px] text-gray-400 font-medium">({{ $catProducts->count() }})</span>
        </div>
        <a href="/products?cat={{ urlencode($catName) }}" class="text-primary text-xs font-semibold">
            Ellame Paaru →
        </a>
    </div>

    {{-- Horizontal scroll row --}}
    <div class="flex gap-3 overflow-x-auto px-4 pb-2 scrollbar-hide">
        @foreach($catProducts as $p)
        <div class="flex-shrink-0 w-[160px] bg-white rounded-3xl overflow-hidden shadow-sm"
             x-data="{ wished: $store.wishlist.has('{{ $p['id'] }}') }"
             x-init="$watch('$store.wishlist.items', () => { wished = $store.wishlist.has('{{ $p['id'] }}') })">

            {{-- Image --}}
            <a href="/products/{{ $p['id'] }}" class="block relative h-[110px] bg-gray-50">
                <img src="{{ $p['img_sm'] }}" alt="{{ $p['name'] }}"
                     class="w-full h-full object-cover"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                {{-- Fallback --}}
                <div class="absolute inset-0 hidden items-center justify-center flex-col gap-1 {{ $meta['color'] }}">
                    <span class="text-4xl">{{ $meta['emoji'] }}</span>
                    <span class="text-[9px] text-gray-500 font-medium px-2 text-center leading-tight">{{ $p['brand'] }}</span>
                </div>

                {{-- Badge --}}
                @if($p['badge'])
                <span class="absolute bottom-1.5 left-1.5 {{ $p['bc'] }} text-[8px] font-bold px-1.5 py-0.5 rounded-full leading-tight">
                    {{ $p['badge'] }}
                </span>
                @endif

                {{-- Heart --}}
                <button @click.prevent="$store.wishlist.toggle('{{ $p['id'] }}'); wished = !wished"
                        class="absolute top-1.5 right-1.5 w-6 h-6 bg-white rounded-full shadow
                               flex items-center justify-center active:scale-90 transition-transform">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none">
                        <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"
                              stroke="#1D9E75" stroke-width="2" stroke-linejoin="round"
                              :fill="wished ? '#1D9E75' : 'none'"/>
                    </svg>
                </button>
            </a>

            {{-- Info --}}
            <div class="p-2.5">
                <p class="text-[10px] text-gray-400 font-medium truncate">{{ $p['brand'] }}</p>
                <a href="/products/{{ $p['id'] }}"
                   class="block text-[12px] font-bold text-primary-deeper mt-0.5 leading-tight line-clamp-2 mb-1.5 min-h-[30px]">
                    {{ $p['name'] }}
                </a>

                {{-- Price --}}
                @php
                    $pt = $p['price_type'] ?? 'fixed';
                @endphp
                <div class="flex items-center justify-between">
                    @if($pt === 'ask' || empty($p['price']))
                        <span class="text-[10px] text-gray-400 italic leading-tight">Rate<br>kelunga</span>
                    @elseif($pt === 'loose')
                        <div>
                            <span class="text-[13px] font-extrabold text-purple-600">₹{{ $p['price'] }}</span>
                            <span class="text-[8px] text-gray-400 block">/ 100g</span>
                        </div>
                    @elseif($pt === 'multi')
                        <span class="text-[11px] font-bold text-blue-600 leading-tight">{{ $p['unit'] }}</span>
                    @else
                        <span class="text-[15px] font-extrabold text-primary-deeper">₹{{ $p['price'] }}</span>
                    @endif

                    @php
                        $isAsk2 = $pt === 'ask' || empty($p['price']);
                        if ($isAsk2) {
                            $wa = 'Vanakkam! ' . $p['name'] . ' rate enna?';
                        } elseif ($pt === 'loose') {
                            $wa = 'Vanakkam! Enakku ' . $p['name'] . ' venum. Evvalavu gram venum sollunga.';
                        } elseif ($pt === 'multi') {
                            $wa = 'Vanakkam! Enakku ' . $p['name'] . ' (' . $p['unit'] . ') venum.';
                        } else {
                            $wa = 'Vanakkam! Enakku ' . $p['name'] . ' - ₹' . $p['price'] . ' order pannum.';
                        }
                    @endphp

                    <a href="https://wa.me/919999999999?text={{ urlencode($wa) }}"
                       class="w-7 h-7 {{ $isAsk2 ? 'bg-[#25D366]' : 'bg-primary' }} rounded-full
                              flex items-center justify-center shadow-sm active:scale-90 transition-transform flex-shrink-0">
                        <svg width="11" height="11" viewBox="0 0 14 14" fill="none">
                            <path d="M7 1v12M1 7h12" stroke="white" stroke-width="2.2" stroke-linecap="round"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</section>
@endif
@endforeach

{{-- ── DELIVERY CTA ─────────────────────────── --}}
<section class="px-4 pb-2">
    <div class="bg-white border-2 border-primary rounded-2xl p-6 flex flex-col items-center text-center shadow-sm">
        <div class="w-14 h-14 bg-surface-green rounded-full flex items-center justify-center mb-3">
            <svg width="30" height="22" viewBox="0 0 33 24" fill="none">
                <path d="M1 1H22V17H1V1Z" stroke="#1D9E75" stroke-width="1.8" stroke-linejoin="round"/>
                <path d="M22 7H28L32 13V17H22V7Z" stroke="#1D9E75" stroke-width="1.8" stroke-linejoin="round"/>
                <circle cx="7" cy="21" r="2.5" stroke="#1D9E75" stroke-width="1.8"/>
                <circle cx="26" cy="21" r="2.5" stroke="#1D9E75" stroke-width="1.8"/>
            </svg>
        </div>
        <h3 class="text-primary-deeper font-bold text-base mb-1">Home Delivery Available!</h3>
        <p class="text-brand-muted text-sm mb-4 leading-relaxed">30 mins-la delivery. Phone panni order pannunga.</p>
        <a href="tel:+919999999999"
           class="bg-primary text-white rounded-full w-full h-12 flex items-center justify-center font-bold text-[15px]">
            Ippo Call Pannunga
        </a>
    </div>
</section>

@endsection

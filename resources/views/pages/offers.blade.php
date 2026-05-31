@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="bg-primary-dark px-4 pt-5 pb-8 rounded-b-4xl">
    <h1 class="text-white font-extrabold text-xl mb-0.5">Iniku Special Offers! 🎉</h1>
    <p class="text-white/80 text-sm">Namma kadai-la inaikku vandha deals!</p>
</div>

<div class="px-4 -mt-4">

    {{-- ── COMBO DEALS ─────────────────────── --}}
    <h2 class="text-primary font-bold text-base mb-3 mt-2">Combo Deals</h2>

    <div class="flex flex-col gap-4 mb-6">
        @foreach([
            [
                'title'   => 'Breakfast Combo',
                'items'   => 'Milk 500ml + Bread + Butter',
                'original'=> 120,
                'offer'   => 95,
                'save'    => 25,
                'badge'   => 'SAVE ₹25',
                'bg'      => 'bg-blue-50',
                'border'  => 'border-blue-200',
                'color'   => 'text-blue-700',
                'emoji'   => '🥛',
            ],
            [
                'title'   => 'Masala Super Pack',
                'items'   => 'Sambar Masala + Rasam Powder + Chilli',
                'original'=> 175,
                'offer'   => 140,
                'save'    => 35,
                'badge'   => 'SAVE ₹35',
                'bg'      => 'bg-orange-50',
                'border'  => 'border-orange-200',
                'color'   => 'text-orange-700',
                'emoji'   => '🌶️',
            ],
            [
                'title'   => 'Biscuit Party Pack',
                'items'   => 'Good Day + Hide & Seek + Marie Gold',
                'original'=> 90,
                'offer'   => 72,
                'save'    => 18,
                'badge'   => '20% OFF',
                'bg'      => 'bg-yellow-50',
                'border'  => 'border-yellow-200',
                'color'   => 'text-yellow-700',
                'emoji'   => '🍪',
            ],
            [
                'title'   => 'Soap Combo',
                'items'   => 'Pears + Lifebuoy + Dettol',
                'original'=> 175,
                'offer'   => 145,
                'save'    => 30,
                'badge'   => 'SAVE ₹30',
                'bg'      => 'bg-purple-50',
                'border'  => 'border-purple-200',
                'color'   => 'text-purple-700',
                'emoji'   => '🧼',
            ],
        ] as $combo)
        <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100">
            <div class="{{ $combo['bg'] }} {{ $combo['border'] }} border-b px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-2xl">{{ $combo['emoji'] }}</span>
                    <div>
                        <p class="font-bold text-gray-800 text-[15px]">{{ $combo['title'] }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $combo['items'] }}</p>
                    </div>
                </div>
                <span class="{{ $combo['color'] }} {{ $combo['bg'] }} border {{ $combo['border'] }}
                              text-[10px] font-extrabold px-2.5 py-1 rounded-full whitespace-nowrap">
                    {{ $combo['badge'] }}
                </span>
            </div>
            <div class="px-4 py-3 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-400 line-through">₹{{ $combo['original'] }}</p>
                    <p class="text-xl font-extrabold text-primary-deeper">₹{{ $combo['offer'] }}</p>
                </div>
                <a href="https://wa.me/919999999999?text=Hi!+{{ urlencode($combo['title']) }}+combo+order+pannum."
                   class="bg-primary text-white text-sm font-bold px-5 py-2.5 rounded-full no-underline flex items-center gap-2">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="white">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Order
                </a>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ── ₹500+ FREE DELIVERY BANNER ──────── --}}
    <div class="bg-gradient-to-r from-primary-dark to-primary rounded-3xl p-5 mb-6 flex items-center gap-4">
        <div class="text-4xl">🚚</div>
        <div>
            <p class="text-white font-extrabold text-[15px] leading-tight">₹500+ order-ku FREE Delivery!</p>
            <p class="text-white/80 text-xs mt-1">Ungal veetu varaikkum free-a varum.</p>
        </div>
    </div>

    {{-- ── DAILY DISCOUNTS ──────────────────── --}}
    <h2 class="text-primary font-bold text-base mb-3">Iniku Discount Items</h2>
    <div class="grid grid-cols-2 gap-3 mb-4">
        @foreach([
            ['name'=>'Toor Dal',      'price'=>98,  'cut'=>115, 'pct'=>15, 'img'=>'https://images.unsplash.com/photo-1515543904379-3d757abe528a?w=300&h=200&fit=crop&q=80'],
            ['name'=>'Basmati Rice',  'price'=>145, 'cut'=>170, 'pct'=>15, 'img'=>'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=300&h=200&fit=crop&q=80'],
            ['name'=>'Good Day',      'price'=>30,  'cut'=>35,  'pct'=>14, 'img'=>'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=300&h=200&fit=crop&q=80'],
            ['name'=>'Pears Soap',    'price'=>65,  'cut'=>75,  'pct'=>13, 'img'=>'https://images.unsplash.com/photo-1607006344380-b6775a0824a7?w=300&h=200&fit=crop&q=80'],
        ] as $item)
        <div class="bg-white rounded-3xl overflow-hidden shadow-sm">
            <div class="relative h-[100px] bg-gray-50">
                <img src="{{ $item['img'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                <span class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full">
                    {{ $item['pct'] }}% OFF
                </span>
            </div>
            <div class="p-3">
                <p class="font-bold text-primary-deeper text-[13px] mb-1">{{ $item['name'] }}</p>
                <p class="text-xs text-gray-400 line-through mb-0.5">₹{{ $item['cut'] }}</p>
                <p class="text-[17px] font-extrabold text-primary-deeper">₹{{ $item['price'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection

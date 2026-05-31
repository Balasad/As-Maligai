@extends('layouts.app')

@section('content')

@php
$allProducts = [
    ['id'=>'p1', 'brand'=>'Dairy Milk',  'name'=>'Silk Roast Almond',   'price'=>120,'unit'=>'40g',   'img'=>'https://images.unsplash.com/photo-1548907040-4baa42d10919?w=300&h=200&fit=crop&q=80'],
    ['id'=>'p2', 'brand'=>'Aavin',       'name'=>'Full Cream Milk',      'price'=>35, 'unit'=>'500ml', 'img'=>'https://images.unsplash.com/photo-1563636619-e9143da7973b?w=300&h=200&fit=crop&q=80'],
    ['id'=>'p3', 'brand'=>'Aavin',       'name'=>'Curd',                 'price'=>28, 'unit'=>'400g',  'img'=>'https://images.unsplash.com/photo-1571212515416-fef01fc43637?w=300&h=200&fit=crop&q=80'],
    ['id'=>'p4', 'brand'=>'Gold Winner', 'name'=>'Basmati Rice',         'price'=>145,'unit'=>'1kg',   'img'=>'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=300&h=200&fit=crop&q=80'],
    ['id'=>'p5', 'brand'=>'Namma Kadai', 'name'=>'Toor Dal',             'price'=>98, 'unit'=>'500g',  'img'=>'https://images.unsplash.com/photo-1515543904379-3d757abe528a?w=300&h=200&fit=crop&q=80'],
    ['id'=>'p6', 'brand'=>'MDH',         'name'=>'Sambar Masala',        'price'=>55, 'unit'=>'100g',  'img'=>'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=300&h=200&fit=crop&q=80'],
    ['id'=>'p7', 'brand'=>'Britannia',   'name'=>'Good Day Biscuits',    'price'=>30, 'unit'=>'120g',  'img'=>'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=300&h=200&fit=crop&q=80'],
    ['id'=>'p8', 'brand'=>'Parle',       'name'=>'Hide & Seek',          'price'=>25, 'unit'=>'100g',  'img'=>'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=300&h=200&fit=crop&q=80'],
    ['id'=>'p9', 'brand'=>'Pears',       'name'=>'Transparent Soap',     'price'=>65, 'unit'=>'75g',   'img'=>'https://images.unsplash.com/photo-1607006344380-b6775a0824a7?w=300&h=200&fit=crop&q=80'],
    ['id'=>'p10','brand'=>'Lifebuoy',    'name'=>'Total 10 Soap',        'price'=>45, 'unit'=>'100g',  'img'=>'https://images.unsplash.com/photo-1584305574647-0cc949a2bb9f?w=300&h=200&fit=crop&q=80'],
    ['id'=>'p11','brand'=>'Dettol',      'name'=>'Original Soap',        'price'=>52, 'unit'=>'75g',   'img'=>'https://images.unsplash.com/photo-1584305574647-0cc949a2bb9f?w=300&h=200&fit=crop&q=80'],
    ['id'=>'p12','brand'=>'Namma Kadai', 'name'=>'Coconut Oil',          'price'=>88, 'unit'=>'200ml', 'img'=>'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=300&h=200&fit=crop&q=80'],
];
@endphp

<div class="px-4 pt-5 pb-4"
     x-data="{
         allProducts: {{ json_encode($allProducts) }},
         get items() {
             return this.allProducts.filter(p => $store.wishlist.has(p.id));
         },
         buildWAMessage() {
             const names = this.items.map(p => p.name + ' (' + p.unit + ') - ₹' + p.price).join('\n');
             return encodeURIComponent('Vanakkam! Enakku intha items venum:\n\n' + names + '\n\nPlease confirm pannunga 🙏');
         }
     }">

    <h1 class="text-primary-deeper font-extrabold text-xl mb-1">Ungal Favourite Items ❤️</h1>
    <p class="text-brand-muted text-sm mb-5">Save pannina items ellam inga irukkum.</p>

    {{-- Empty state --}}
    <div x-show="items.length === 0" class="flex flex-col items-center justify-center py-20 text-center">
        <span class="text-6xl mb-4">🛒</span>
        <p class="text-gray-700 font-bold text-base mb-1">Ippo enna-um illai!</p>
        <p class="text-gray-400 text-sm mb-5">Products page-la heart tap pannunga.</p>
        <a href="/products"
           class="bg-primary text-white font-bold px-6 py-3 rounded-full text-sm">
            Products Paaru →
        </a>
    </div>

    {{-- Wishlist grid --}}
    <div x-show="items.length > 0">

        {{-- Order All via WhatsApp --}}
        <a :href="`https://wa.me/919999999999?text=${buildWAMessage()}`"
           class="flex items-center justify-center gap-2 bg-[#25D366] text-white font-bold
                  rounded-2xl h-12 w-full mb-5 shadow-sm">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Ellame Order Pannunga (<span x-text="items.length"></span> items)
        </a>

        <div class="grid grid-cols-2 gap-3">
            <template x-for="p in items" :key="p.id">
                <div class="bg-white rounded-3xl overflow-hidden shadow-sm"
                     x-data="{ wished: true }">
                    <div class="relative bg-gray-50 h-[120px]">
                        <img :src="p.img" :alt="p.name" class="w-full h-full object-cover">
                        <button @click="$store.wishlist.toggle(p.id)"
                                class="absolute top-2 right-2 w-7 h-7 bg-white rounded-full shadow
                                       flex items-center justify-center active:scale-90 transition-transform">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="#1D9E75">
                                <path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"
                                      stroke="#1D9E75" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                    <div class="p-3">
                        <p class="text-[11px] text-brand-muted font-medium" x-text="p.brand"></p>
                        <p class="text-[13px] font-bold text-primary-deeper mt-0.5 mb-2 leading-tight">
                            <span x-text="p.name"></span>
                            <span class="text-[11px] font-normal text-gray-400" x-text="' ' + p.unit"></span>
                        </p>
                        <div class="flex items-center justify-between">
                            <span class="text-[18px] font-extrabold text-primary-deeper">₹<span x-text="p.price"></span></span>
                            <a :href="`https://wa.me/919999999999?text=${encodeURIComponent('Vanakkam! Enakku ' + p.name + ' (' + p.unit + ') - ₹' + p.price + ' order pannum.')}`"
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

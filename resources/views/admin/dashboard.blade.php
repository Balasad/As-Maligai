<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin – AS Maligai</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans">

{{-- ── TOP BAR ──────────────────────────────── --}}
<header class="bg-primary-dark sticky top-0 z-50 shadow-md">
    <div class="max-w-5xl mx-auto flex items-center justify-between px-4 h-14">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                <span class="text-white font-extrabold text-sm">AS</span>
            </div>
            <div>
                <p class="text-white font-bold text-sm leading-tight">AS Maligai Admin</p>
                <p class="text-white/60 text-[10px]">{{ count($products) }} products</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="/" target="_blank"
               class="text-white/80 text-xs font-medium flex items-center gap-1 hover:text-white">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none">
                    <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6" stroke="currentColor" stroke-width="2"/>
                    <polyline points="15,3 21,3 21,9" stroke="currentColor" stroke-width="2"/>
                    <line x1="10" y1="14" x2="21" y2="3" stroke="currentColor" stroke-width="2"/>
                </svg>
                View Site
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="bg-white/20 text-white text-xs font-semibold px-3 py-1.5 rounded-lg hover:bg-white/30">
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>

<div class="max-w-5xl mx-auto px-4 py-6">

    {{-- Success toast --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 rounded-2xl px-4 py-3 mb-5 flex items-center gap-2 font-medium text-sm">
        ✅ {{ session('success') }}
    </div>
    @endif

    {{-- Stats row --}}
    @php
        $inStock  = collect($products)->filter(fn($p) => ($p['in_stock'] ?? true) !== false)->count();
        $outStock = count($products) - $inStock;
        $cats     = collect($products)->groupBy('cat')->count();
        $overrides = [];
        $path = storage_path('app/product_overrides.json');
        if (file_exists($path)) $overrides = json_decode(file_get_contents($path), true) ?? [];
    @endphp
    <div class="grid grid-cols-4 gap-3 mb-6">
        @foreach([
            ['label'=>'Total Products', 'value'=>count($products), 'color'=>'text-primary-deeper', 'bg'=>'bg-surface-green'],
            ['label'=>'In Stock',       'value'=>$inStock,         'color'=>'text-green-700',      'bg'=>'bg-green-50'],
            ['label'=>'Out of Stock',   'value'=>$outStock,        'color'=>'text-red-600',        'bg'=>'bg-red-50'],
            ['label'=>'Categories',     'value'=>$cats,            'color'=>'text-blue-700',       'bg'=>'bg-blue-50'],
        ] as $stat)
        <div class="bg-white rounded-2xl p-4 shadow-sm text-center">
            <p class="text-2xl font-extrabold {{ $stat['color'] }}">{{ $stat['value'] }}</p>
            <p class="text-[10px] text-gray-500 font-medium mt-0.5">{{ $stat['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Category filter tabs --}}
    @php
        $categories = collect($products)->groupBy('cat')->keys()->toArray();
        array_unshift($categories, 'All');
    @endphp
    <div x-data="{ activeCat: 'All' }" class="mb-5">

        <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-hide">
            @foreach($categories as $cat)
            <button @click="activeCat = '{{ $cat }}'"
                    class="flex-shrink-0 px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors"
                    :class="activeCat === '{{ $cat }}' ? 'bg-primary text-white' : 'bg-white text-gray-600 shadow-sm'">
                {{ $cat }}
            </button>
            @endforeach
        </div>

        {{-- Product table --}}
        <div class="space-y-3 mt-4">
            @foreach(collect($products)->groupBy('cat') as $cat => $catProducts)
            <div x-show="activeCat === 'All' || activeCat === '{{ $cat }}'">

                {{-- Category header --}}
                <div class="flex items-center gap-2 mb-2 mt-4">
                    <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider">{{ $cat }}</h2>
                    <span class="text-[10px] text-gray-400">({{ $catProducts->count() }})</span>
                </div>

                @foreach($catProducts as $p)
                @php
                    $isOut      = ($p['in_stock'] ?? true) === false;
                    $isModified = isset($overrides[$p['id']]);
                @endphp
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden
                            {{ $isOut ? 'opacity-60' : '' }}">

                    {{-- Product row --}}
                    <div class="flex items-center gap-3 p-3">
                        {{-- Image --}}
                        <div class="w-14 h-14 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0">
                            <img src="{{ $p['img_sm'] }}" alt="{{ $p['name'] }}"
                                 class="w-full h-full object-cover"
                                 onerror="this.style.display='none'">
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <p class="text-xs text-gray-400 font-medium">{{ $p['brand'] }}</p>
                                @if($isModified)
                                <span class="text-[9px] bg-blue-100 text-blue-600 font-bold px-1.5 py-0.5 rounded-full">EDITED</span>
                                @endif
                                @if($isOut)
                                <span class="text-[9px] bg-red-100 text-red-600 font-bold px-1.5 py-0.5 rounded-full">OUT OF STOCK</span>
                                @endif
                            </div>
                            <p class="text-sm font-bold text-gray-800 truncate">{{ $p['name'] }}</p>
                            <div class="flex items-center gap-2 mt-0.5">
                                @if(($p['price_type'] ?? 'fixed') === 'ask' || empty($p['price']))
                                    <span class="text-xs text-gray-400 italic">Rate varies</span>
                                @elseif(($p['price_type'] ?? 'fixed') === 'loose')
                                    <span class="text-xs font-bold text-purple-600">₹{{ $p['price'] }}/100g</span>
                                @elseif(($p['price_type'] ?? 'fixed') === 'multi')
                                    <span class="text-xs font-bold text-blue-600">{{ $p['unit'] }}</span>
                                @else
                                    <span class="text-sm font-extrabold text-primary-deeper">₹{{ $p['price'] }}</span>
                                @endif
                                <span class="text-[10px] text-gray-300">{{ $p['unit'] }}</span>
                                @if($p['badge'])
                                <span class="{{ $p['bc'] }} text-[9px] font-bold px-1.5 py-0.5 rounded-full">{{ $p['badge'] }}</span>
                                @endif
                            </div>
                        </div>

                        {{-- Edit toggle --}}
                        <button x-data
                                @click="$refs.form_{{ $p['id'] }}.classList.toggle('hidden')"
                                class="w-9 h-9 bg-gray-100 rounded-xl flex items-center justify-center flex-shrink-0 hover:bg-gray-200">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" stroke="#374151" stroke-width="2"/>
                                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" stroke="#374151" stroke-width="2"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Edit form (hidden by default) --}}
                    <div id="form_{{ $p['id'] }}" x-ref="form_{{ $p['id'] }}" class="hidden border-t border-gray-100 bg-gray-50 px-4 py-4">
                        <form method="POST" action="{{ route('admin.update', $p['id']) }}">
                            @csrf
                            <div class="grid grid-cols-2 gap-3 mb-3">

                                {{-- Price --}}
                                <div>
                                    <label class="text-[11px] font-semibold text-gray-600 mb-1 block">Price (₹)</label>
                                    <input type="number" name="price"
                                           value="{{ $p['price'] ?? '' }}"
                                           placeholder="e.g. 35"
                                           class="w-full border border-gray-200 rounded-xl px-3 h-10 text-sm outline-none focus:border-primary">
                                </div>

                                {{-- Price Type --}}
                                <div>
                                    <label class="text-[11px] font-semibold text-gray-600 mb-1 block">Price Type</label>
                                    <select name="price_type"
                                            class="w-full border border-gray-200 rounded-xl px-3 h-10 text-sm outline-none focus:border-primary bg-white">
                                        @foreach(['fixed'=>'Fixed','loose'=>'Loose/Rate','multi'=>'Multi-price','ask'=>'Ask (no price)'] as $val => $label)
                                        <option value="{{ $val }}" {{ ($p['price_type'] ?? 'fixed') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Badge --}}
                                <div>
                                    <label class="text-[11px] font-semibold text-gray-600 mb-1 block">Badge</label>
                                    <select name="badge"
                                            class="w-full border border-gray-200 rounded-xl px-3 h-10 text-sm outline-none focus:border-primary bg-white">
                                        @foreach(['' => 'No badge', 'Bestseller ⭐' => 'Bestseller ⭐', 'Fresh Today 🌿' => 'Fresh Today 🌿', 'Low Stock ⚠️' => 'Low Stock ⚠️'] as $val => $label)
                                        <option value="{{ $val }}" {{ $p['badge'] === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Stock toggle --}}
                                <div>
                                    <label class="text-[11px] font-semibold text-gray-600 mb-1 block">Stock Status</label>
                                    <select name="in_stock"
                                            class="w-full border border-gray-200 rounded-xl px-3 h-10 text-sm outline-none focus:border-primary bg-white">
                                        <option value="1" {{ ($p['in_stock'] ?? true) !== false ? 'selected' : '' }}>✅ In Stock</option>
                                        <option value="0" {{ ($p['in_stock'] ?? true) === false ? 'selected' : '' }}>❌ Out of Stock</option>
                                    </select>
                                </div>

                            </div>

                            <div class="flex gap-2">
                                <button type="submit"
                                        class="flex-1 h-10 bg-primary text-white text-sm font-bold rounded-xl">
                                    Save Changes
                                </button>
                                @if($isModified)
                                <form method="POST" action="{{ route('admin.reset', $p['id']) }}" class="flex-shrink-0">
                                    @csrf
                                    <button type="submit"
                                            class="h-10 px-4 bg-gray-200 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-300"
                                            onclick="return confirm('Reset to original?')">
                                        Reset
                                    </button>
                                </form>
                                @endif
                            </div>
                        </form>
                    </div>

                </div>
                @endforeach
            </div>
            @endforeach
        </div>
    </div>

</div>

</body>
</html>

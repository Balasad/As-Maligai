@php $route = request()->route()?->getName() ?? 'home'; @endphp

<nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-[430px] z-50 bg-white border-t border-gray-200">
    <div class="flex items-center justify-around px-2 pt-2 pb-3">

        @foreach([
            ['name'=>'home',     'href'=>'/',         'label'=>'Home',
             'icon'=>'<path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" stroke="CCC" stroke-width="2" stroke-linejoin="round"/><polyline points="9,22 9,12 15,12 15,22" stroke="CCC" stroke-width="2" stroke-linejoin="round"/>'],
            ['name'=>'products', 'href'=>'/products', 'label'=>'Products',
             'icon'=>'<rect x="2" y="3" width="7" height="7" rx="1" stroke="CCC" stroke-width="2"/><rect x="15" y="3" width="7" height="7" rx="1" stroke="CCC" stroke-width="2"/><rect x="2" y="14" width="7" height="7" rx="1" stroke="CCC" stroke-width="2"/><rect x="15" y="14" width="7" height="7" rx="1" stroke="CCC" stroke-width="2"/>'],
            ['name'=>'offers',   'href'=>'/offers',   'label'=>'Offers',
             'icon'=>'<path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z" stroke="CCC" stroke-width="2" stroke-linejoin="round"/><circle cx="7" cy="7" r="1.5" fill="CCC"/>'],
            ['name'=>'contact',  'href'=>'/contact',  'label'=>'Contact',
             'icon'=>'<path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 11a19.79 19.79 0 01-3.07-8.67A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z" stroke="CCC" stroke-width="2" stroke-linejoin="round"/>'],
        ] as $item)
        @php $active = $route === $item['name']; @endphp
        <a href="{{ $item['href'] }}"
           class="flex flex-col items-center gap-1 px-3 py-1 rounded-full transition-colors
                  {{ $active ? 'bg-surface-green' : '' }}">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                {!! str_replace('CCC', $active ? '#1D9E75' : '#7A9188', $item['icon']) !!}
            </svg>
            <span class="text-[10px] font-{{ $active ? 'bold' : 'medium' }}
                         {{ $active ? 'text-primary' : 'text-brand-muted' }}">
                {{ $item['label'] }}
            </span>
        </a>
        @endforeach

    </div>
</nav>

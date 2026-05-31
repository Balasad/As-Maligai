@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="bg-primary-dark px-4 pt-5 pb-8 rounded-b-4xl">
    <h1 class="text-white font-extrabold text-xl mb-0.5">Engalai Thedi Vanga 📍</h1>
    <p class="text-white/80 text-sm">AS Maligai - Ungal nambikkai kadai</p>
</div>

<div class="px-4 -mt-4 pb-4">

    {{-- ── QUICK ACTION BUTTONS ─────────────── --}}
    <div class="grid grid-cols-2 gap-3 mb-5">
        <a href="https://wa.me/919999999999?text=Vanakkam!+Order+pannum."
           class="bg-[#25D366] text-white rounded-2xl p-4 flex flex-col items-center gap-2 no-underline shadow-sm">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="white">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            <span class="font-bold text-sm">WhatsApp</span>
            <span class="text-xs text-white/80">Order Pannunga</span>
        </a>
        <a href="tel:+919999999999"
           class="bg-primary text-white rounded-2xl p-4 flex flex-col items-center gap-2 no-underline shadow-sm">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 11a19.79 19.79 0 01-3.07-8.67A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"
                      stroke="white" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            <span class="font-bold text-sm">Phone Call</span>
            <span class="text-xs text-white/80">Ippo Pesalam</span>
        </a>
    </div>

    {{-- ── SHOP INFO ─────────────────────────── --}}
    <div class="bg-white rounded-3xl shadow-sm overflow-hidden mb-5">

        {{-- Google Maps embed --}}
        <div class="h-48 bg-gray-100 overflow-hidden">
            <iframe
                src="https://maps.google.com/maps?q=294+East+Street+Uthangal+Cuddalore+Tamil+Nadu&output=embed&z=15"
                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade" class="w-full h-full">
            </iframe>
        </div>

        <div class="p-4 flex flex-col gap-4">

            {{-- Address --}}
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 bg-surface-green rounded-full flex items-center justify-center shrink-0 mt-0.5">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z" stroke="#1D9E75" stroke-width="2"/>
                        <circle cx="12" cy="10" r="3" stroke="#1D9E75" stroke-width="2"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-sm">Kadai Address</p>
                    <p class="text-brand-muted text-sm leading-relaxed mt-0.5">
                        294, East Street,<br>
                        Uthangal, Cuddalore - 607804,<br>
                        Tamil Nadu.
                    </p>
                    <a href="https://maps.google.com/?q=294+East+Street+Uthangal+Cuddalore"
                       class="text-primary text-xs font-semibold mt-1.5 inline-block">
                        Google Maps-la Paaru →
                    </a>
                </div>
            </div>

            <div class="border-t border-gray-100"></div>

            {{-- Phone --}}
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-surface-green rounded-full flex items-center justify-center shrink-0">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                        <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 11a19.79 19.79 0 01-3.07-8.67A2 2 0 012 .18h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"
                              stroke="#1D9E75" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-sm">Phone Number</p>
                    <a href="tel:+919999999999" class="text-primary font-semibold text-sm">+91 99999 99999</a>
                </div>
            </div>

            <div class="border-t border-gray-100"></div>

            {{-- Hours --}}
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 bg-surface-green rounded-full flex items-center justify-center shrink-0 mt-0.5">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10" stroke="#1D9E75" stroke-width="2"/>
                        <polyline points="12,6 12,12 16,14" stroke="#1D9E75" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-sm">Kadai Neram</p>
                    <div class="mt-1 flex flex-col gap-1">
                        @foreach([
                            ['day'=>'Thingal – Sani (Mon–Sat)', 'time'=>'7:00 AM – 9:00 PM'],
                            ['day'=>'Nyayiru (Sunday)',         'time'=>'8:00 AM – 1:00 PM'],
                        ] as $hour)
                        <div class="flex items-center justify-between">
                            <span class="text-brand-muted text-xs">{{ $hour['day'] }}</span>
                            <span class="text-primary-deeper font-semibold text-xs">{{ $hour['time'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ── WHATSAPP ORDER CARD ──────────────── --}}
    <div class="bg-gradient-to-r from-primary-dark to-primary rounded-3xl p-5 flex items-center gap-4">
        <div class="text-4xl">💬</div>
        <div class="flex-1">
            <p class="text-white font-extrabold text-[15px] leading-tight">WhatsApp-la Order Pannunga!</p>
            <p class="text-white/80 text-xs mt-1">Message anuppunga — 30 mins-la home-ku varum.</p>
            <a href="https://wa.me/919999999999?text=Vanakkam!+Order+pannum."
               class="mt-3 bg-white text-primary-dark font-bold text-sm px-4 py-2 rounded-full inline-block no-underline">
                Chat Now →
            </a>
        </div>
    </div>

</div>
@endsection

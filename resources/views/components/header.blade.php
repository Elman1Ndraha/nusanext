@php
    $navigation = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => ['home']],
        ['label' => 'Tentang Kami', 'route' => 'about', 'active' => ['about']],
        ['label' => 'Layanan', 'route' => 'services', 'active' => ['services']],
        ['label' => 'Katalog Website', 'route' => 'catalog', 'active' => ['catalog']],
        ['label' => 'Portofolio', 'route' => 'portfolio', 'active' => ['portfolio*', 'portofolio*']],
        ['label' => 'Tutorial', 'route' => 'tutorials', 'active' => ['tutorials', 'content.read']],
        ['label' => 'Produk Digital', 'route' => 'products', 'active' => ['products']],
        ['label' => 'Blog', 'route' => 'blog', 'active' => ['blog']],
        ['label' => 'Kontak', 'route' => 'contact', 'active' => ['contact*']],
    ];
    $whatsappNumber = preg_replace('/\D+/', '', \App\Services\PageContentManager::get('home', 'whatsapp_number', '+62895321348641'));
    $whatsappMessage = 'Halo Nusanext, saya ingin berkonsultasi.';
@endphp

<header class="fixed inset-x-0 top-0 z-50 border-b border-[#e5e8eb] bg-white/95 backdrop-blur-xl">
    <div class="nx-container flex min-h-20 items-center justify-between gap-5">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5" aria-label="Nusanext — Beranda">
            <img src="{{ asset('logon.png') }}" alt="" class="h-14 w-14 object-contain" width="56" height="56">
            <span class="text-[1.2rem] font-extrabold tracking-[-.055em] text-[#a80000]">nusa<span class="text-[#00b259]">next</span></span>
        </a>

        <nav class="hidden items-center gap-0.5 xl:flex" aria-label="Navigasi utama">
            @foreach($navigation as $item)
                @php $active = request()->routeIs(...$item['active']); @endphp
                <a href="{{ route($item['route']) }}" class="nx-nav-link {{ $active ? 'is-active' : '' }}" @if($active) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode($whatsappMessage) }}" data-whatsapp-number="{{ $whatsappNumber }}" data-whatsapp-message="{{ $whatsappMessage }}" target="_blank" rel="noopener noreferrer" class="nx-button nx-button-green hidden shrink-0 xl:inline-flex">
            <svg class="h-4 w-4" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
                <path d="M16 .4C7.2.4.4 7.2.4 16c0 2.8.7 5.4 2 7.7L0 32l8.5-2.3c2.2 1.2 4.7 1.9 7.5 1.9 8.8 0 15.6-6.8 15.6-15.6S24.8.4 16 .4zm0 28.5c-2.4 0-4.6-.6-6.6-1.7l-.5-.3-5 1.3 1.3-4.9-.3-.5c-1.2-2-1.8-4.3-1.8-6.8 0-7.2 5.8-13 13-13s13 5.8 13 13-5.8 13-13 13z"/>
            </svg>
            WhatsApp Kami
        </a>

        <button type="button" id="mobileMenuBtn" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#e5e8eb] text-slate-700 hover:bg-slate-50 xl:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="mobileMenu">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>

    <nav id="mobileMenu" class="hidden border-t border-[#e5e8eb] bg-white px-4 pb-5 pt-3 shadow-lg xl:hidden" aria-label="Navigasi mobile">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-1">
            @foreach($navigation as $item)
                @php $active = request()->routeIs(...$item['active']); @endphp
                <a href="{{ route($item['route']) }}" class="nx-mobile-link {{ $active ? 'is-active' : '' }}" @if($active) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode($whatsappMessage) }}" data-whatsapp-number="{{ $whatsappNumber }}" data-whatsapp-message="{{ $whatsappMessage }}" target="_blank" rel="noopener noreferrer" class="nx-mobile-link col-span-2 mt-2 justify-center bg-[#00b259] font-bold text-white hover:bg-[#009f50]">
                <svg class="mr-2 h-4 w-4" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M16 .4C7.2.4.4 7.2.4 16c0 2.8.7 5.4 2 7.7L0 32l8.5-2.3c2.2 1.2 4.7 1.9 7.5 1.9 8.8 0 15.6-6.8 15.6-15.6S24.8.4 16 .4zm0 28.5c-2.4 0-4.6-.6-6.6-1.7l-.5-.3-5 1.3 1.3-4.9-.3-.5c-1.2-2-1.8-4.3-1.8-6.8 0-7.2 5.8-13 13-13s13 5.8 13 13-5.8 13-13 13z"/></svg>
                WhatsApp Kami
            </a>
        </div>
    </nav>
</header>

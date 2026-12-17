<footer class="border-t border-[#e5e8eb] bg-white">
    <div class="nx-container grid gap-10 py-12 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr] lg:py-16">
        <div>
            <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-[-.055em] text-[#a80000]">nusa<span class="text-[#00b259]">next</span></a>
            <p class="mt-4 max-w-xs text-sm leading-6 text-slate-500">Partner digital untuk website, sistem, dan produk teknologi yang membantu bisnis berkembang.</p>
        </div>
        <div>
            <h2 class="text-sm font-bold text-slate-900">Jelajahi</h2>
            <ul class="mt-4 space-y-3 text-sm text-slate-500">
                <li><a href="{{ route('services') }}" class="hover:text-[#a80000]">Layanan</a></li>
                <li><a href="{{ route('catalog') }}" class="hover:text-[#a80000]">Katalog Website</a></li>
                <li><a href="{{ route('portfolio') }}" class="hover:text-[#a80000]">Portofolio</a></li>
            </ul>
        </div>
        <div>
            <h2 class="text-sm font-bold text-slate-900">Belajar & Produk</h2>
            <ul class="mt-4 space-y-3 text-sm text-slate-500">
                <li><a href="{{ route('tutorials') }}" class="hover:text-[#a80000]">Tutorial Gratis</a></li>
                <li><a href="{{ route('products') }}" class="hover:text-[#a80000]">Produk Digital</a></li>
                <li><a href="{{ route('blog') }}" class="hover:text-[#a80000]">Artikel & Blog</a></li>
            </ul>
        </div>
        <div>
            <h2 class="text-sm font-bold text-slate-900">Hubungi Kami</h2>
            <ul class="mt-4 space-y-3 text-sm text-slate-500">
                <li><a href="{{ route('about') }}" class="hover:text-[#a80000]">Tentang Nusanext</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-[#a80000]">Kontak & Konsultasi</a></li>
                <li><a href="mailto:nusanext@gmail.com" class="hover:text-[#a80000]">nusanext@gmail.com</a></li>
            </ul>
            <div class="mt-4 flex flex-wrap gap-3 text-sm">
                @foreach(['Instagram' => 'contact_instagram_url', 'Facebook' => 'contact_facebook_url', 'LinkedIn' => 'contact_linkedin_url'] as $label => $key)
                    @php $socialUrl = \App\Services\PageContentManager::get('contact', $key); @endphp
                    @if($socialUrl)
                        <a href="{{ $socialUrl }}" target="_blank" rel="noopener noreferrer" class="text-slate-500 hover:text-[#a80000]">{{ $label }} ↗</a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    <div class="border-t border-[#e5e8eb]">
        <div class="nx-container flex flex-col gap-2 py-5 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} Nusanext. Semua hak dilindungi.</p>
            <p>Digital agency · Produk digital · Tutorial gratis</p>
        </div>
    </div>
</footer>

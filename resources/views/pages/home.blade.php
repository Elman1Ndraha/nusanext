@extends('components.layout')

@section('title', 'Nusanext — Digital Agency & Product Studio')
@section('meta_description', 'Nusanext membantu bisnis berkembang melalui jasa pembuatan website, aplikasi web, sistem informasi, produk digital, dan tutorial gratis. Konsultasi proyek langsung via WhatsApp.')

@section('content')
@php
    $number = preg_replace('/\D+/', '', \App\Services\PageContentManager::get('home', 'whatsapp_number', '+62895321348641'));
    $heroTitle = \App\Services\PageContentManager::get('home', 'hero_title', 'Selamat Datang di Nusanext');
    $heroDescription = \App\Services\PageContentManager::get('home', 'hero_description', 'Kami adalah tim profesional yang berdedikasi untuk menghadirkan solusi digital terbaik. Dengan pengalaman bertahun-tahun, kami siap membawa bisnis Anda ke level selanjutnya.');
    $heroCardTitle = \App\Services\PageContentManager::get('home', 'hero_card_title', 'Inovasi Digital');
    $heroCardDescription = \App\Services\PageContentManager::get('home', 'hero_card_description', 'Transformasi bisnis Anda dengan teknologi modern, solusi digital kreatif, dan pengembangan sistem yang profesional.');
    $consultMessage = 'Halo Nusanext, saya tertarik dengan layanan digital Anda.';
    $services = \App\Services\ShowcaseCatalog::items('service')->take(3);
    $websites = \App\Services\ShowcaseCatalog::items('website')->take(3);
    $products = \App\Services\ShowcaseCatalog::items('product')->take(3);
    $tutorials = \App\Services\ShowcaseCatalog::items('tutorial')->take(3);
    $testimonials = \App\Services\ShowcaseCatalog::items('testimonial')->take(3);
    $projects = [
        ['slug' => 'porto-1', 'title' => 'Dashboard Management', 'category' => 'Web Application'],
        ['slug' => 'porto-2', 'title' => 'Online Store', 'category' => 'E-Commerce'],
        ['slug' => 'porto-3', 'title' => 'Startup Landing Page', 'category' => 'Landing Page'],
    ];
@endphp

<section id="beranda" class="relative overflow-hidden border-b border-slate-100 bg-tech-grid">
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-white via-white/85 to-transparent"></div>
    <div class="nx-container relative grid min-h-[650px] items-center gap-12 py-16 md:grid-cols-[1.05fr_.95fr] md:py-24">
        <div class="relative z-10 max-w-2xl">
            <span class="nx-kicker">Digital agency & product studio</span>
            <h1 class="mt-6 max-w-2xl text-4xl font-extrabold leading-[1.08] tracking-[-.065em] text-[#A80000] sm:text-5xl lg:text-[54px]">
                {{ $heroTitle }}
            </h1>
            <p class="mt-7 max-w-xl text-lg leading-8 text-slate-600">
                {{ $heroDescription }}
            </p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="https://wa.me/{{ $number }}?text={{ rawurlencode($consultMessage) }}" data-whatsapp-number="{{ $number }}" data-whatsapp-message="{{ $consultMessage }}" target="_blank" rel="noopener noreferrer" class="nx-button nx-button-green">
                    <svg class="h-5 w-5" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M16 .4C7.2.4.4 7.2.4 16c0 2.8.7 5.4 2 7.7L0 32l8.5-2.3c2.2 1.2 4.7 1.9 7.5 1.9 8.8 0 15.6-6.8 15.6-15.6S24.8.4 16 .4zm0 28.5c-2.4 0-4.6-.6-6.6-1.7l-.5-.3-5 1.3 1.3-4.9-.3-.5c-1.2-2-1.8-4.3-1.8-6.8 0-7.2 5.8-13 13-13s13 5.8 13 13-5.8 13-13 13z"/></svg>
                    WhatsApp Kami
                </a>
                <a href="#layanan" class="nx-button nx-button-outline">Pelajari Selengkapnya <span aria-hidden="true">↗</span></a>
            </div>
            <div class="mt-10 flex flex-wrap items-center gap-x-7 gap-y-3 text-xs font-semibold uppercase tracking-[.13em] text-slate-500">
                <span><span class="mr-2 text-[#00b259]">●</span>Website & sistem</span>
                <span><span class="mr-2 text-[#00b259]">●</span>Produk digital</span>
                <span><span class="mr-2 text-[#00b259]">●</span>Tutorial gratis</span>
            </div>
        </div>

        @include('components.ai-glass-card', ['title' => $heroCardTitle, 'description' => $heroCardDescription])
    </div>
</section>

<section id="layanan" class="nx-section nx-section-soft">
    <div class="nx-container">
        <div class="nx-section-heading">
            <span class="nx-kicker">Apa yang kami kerjakan</span>
            <h2>Layanan Unggulan</h2>
            <p>Dari ide pertama hingga sistem siap digunakan, kami menghadirkan solusi digital profesional yang siap membawa bisnis Anda berkembang.</p>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @foreach($services as $index => $service)
                @php
                    $serviceMessage = implode("\n", [
                        'Halo Nusanext, saya tertarik dengan layanan ' . $service['title'] . '.',
                        'Kategori: ' . $service['category'],
                        'Estimasi harga: ' . $service['price'],
                        'Catatan/pertanyaan: ',
                    ]);
                @endphp
                <article class="nx-card nx-card-hover flex h-full flex-col p-6 sm:p-7">
                    <div class="flex items-start justify-between">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $index === 1 ? 'bg-[#e9f8f0] text-[#008943]' : 'bg-[#fff1f1] text-[#a80000]' }}">
                            @if($index === 0)
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5.5A1.5 1.5 0 014.5 4h15A1.5 1.5 0 0121 5.5v13a1.5 1.5 0 01-1.5 1.5h-15A1.5 1.5 0 013 18.5v-13zM3 8h18M7 6h.01M10 6h.01"/></svg>
                            @elseif($index === 1)
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 16v-4m4 4V8m4 8v-6m4 6V5"/></svg>
                            @else
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8m-8 5h8m-8 5h5m-8 4h14a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            @endif
                        </span>
                        <span class="text-xs font-bold tracking-widest text-slate-300">0{{ $index + 1 }}</span>
                    </div>
                    <p class="mt-6 text-[.68rem] font-extrabold uppercase tracking-[.14em] text-[#a80000]">{{ $service['category'] }}</p>
                    <h3 class="mt-2 text-xl font-bold tracking-[-.035em] text-slate-900">{{ $service['title'] }}</h3>
                    <p class="mt-3 flex-1 text-sm leading-6 text-slate-600">{{ $service['description'] }}</p>
                    <a href="https://wa.me/{{ $number }}?text={{ rawurlencode($serviceMessage) }}" data-whatsapp-number="{{ $number }}" data-whatsapp-message="{{ $serviceMessage }}" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-[#00a653] hover:text-[#008943]">Pesan via WhatsApp <span aria-hidden="true">↗</span></a>
                </article>
            @endforeach
        </div>
        <div class="mt-7 text-center"><a href="{{ route('services') }}" class="nx-button nx-button-outline">Jelajahi semua layanan <span aria-hidden="true">→</span></a></div>
    </div>
</section>

<section class="nx-section">
    <div class="nx-container">
        <div class="flex flex-wrap items-end justify-between gap-5">
            <div class="nx-section-heading mb-8">
                <span class="nx-kicker">Mulai dari yang siap</span>
                <h2>Website yang siap tumbuh bersama bisnis.</h2>
                <p>Pilih titik awal yang tepat, lalu sesuaikan dengan kebutuhan Anda.</p>
            </div>
            <a href="{{ route('catalog') }}" class="mb-9 text-sm font-bold text-[#a80000] hover:underline">Lihat katalog lengkap <span aria-hidden="true">↗</span></a>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            @foreach($websites as $website)
                @php
                    $websiteImageUrl = $website['image_url'] ?? null;
                    if (is_string($websiteImageUrl) && str_starts_with($websiteImageUrl, '/images/')) {
                        $websiteImageUrl = asset('images/' . rawurlencode(basename($websiteImageUrl)));
                    }
                    $websiteMessage = implode("\n", [
                        'Halo Nusanext, saya tertarik dengan katalog website ' . $website['title'] . '.',
                        'Kategori: ' . $website['category'],
                        'Estimasi harga: ' . $website['price'],
                        'Catatan/pertanyaan: ',
                    ]);
                @endphp
                <article class="nx-card nx-card-hover overflow-hidden p-3">
                    <div class="nx-preview">
                        @if(!empty($websiteImageUrl))
                            <img src="{{ $websiteImageUrl }}"
                                 alt="Tampilan {{ $website['title'] }}"
                                 class="absolute inset-0 h-full w-full object-cover object-top"
                                 loading="lazy">
                        @else
                            <div class="nx-preview-window">
                                <div class="nx-preview-toolbar"><span></span><span></span><span></span><i class="ml-auto h-1.5 w-12 rounded bg-slate-100"></i></div>
                                <div class="nx-preview-content">
                                    <div class="space-y-2"><div class="h-2 w-1/2 rounded bg-[#a80000]"></div><div class="h-2 w-4/5 rounded bg-slate-200"></div><div class="nx-preview-block is-accent"></div></div>
                                    <div class="space-y-2"><div class="nx-preview-block"></div><div class="nx-preview-block"></div><div class="h-7 rounded-lg bg-[#e8f7ef]"></div></div>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="p-4 sm:p-5">
                        <p class="text-[.68rem] font-extrabold uppercase tracking-[.14em] text-[#a80000]">{{ $website['category'] }}</p>
                        <h3 class="mt-2 text-lg font-bold tracking-[-.03em] text-slate-900">{{ $website['title'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $website['description'] }}</p>
                        <div class="mt-4 flex items-center justify-between gap-3">
                            <span class="text-sm font-bold text-slate-900">{{ $website['price'] }}</span>
                            <a href="https://wa.me/{{ $number }}?text={{ rawurlencode($websiteMessage) }}" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-[#00a653]">Tanya paket ↗</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="nx-section bg-[#990000] text-white">
    <div class="nx-container grid items-center gap-10 md:grid-cols-[.8fr_1.2fr]">
        <div>
            <span class="nx-kicker !text-[#ffd0d0]">Paket website</span>
            <h2 class="mt-4 text-4xl font-extrabold tracking-[-.06em] sm:text-5xl">Satu langkah lebih dekat ke online.</h2>
            <p class="mt-5 max-w-md leading-7 text-white/75">Pilih paket awal. Kami bantu sesuaikan ruang lingkup dan fitur sebelum proyek dimulai.</p>
            <a href="{{ route('contact') }}" class="nx-button mt-7 bg-white text-[#990000] hover:bg-[#fff3f3]">Diskusikan kebutuhan <span aria-hidden="true">↗</span></a>
        </div>
        <div class="grid gap-3 sm:grid-cols-3">
            @foreach([
                ['name' => 'Paket Basic', 'price' => '250rb – 700rb', 'note' => 'Landing page & promosi personal'],
                ['name' => 'Paket Bisnis', 'price' => '750rb – 1.5Jt', 'note' => 'Pilihan untuk UMKM & perusahaan'],
                ['name' => 'Paket Custom', 'price' => 'Sesuai kebutuhan', 'note' => 'Sistem web dan alur kerja khusus'],
            ] as $package)
                <article class="rounded-2xl border border-white/20 bg-white/10 p-5 backdrop-blur">
                    <span class="text-xs font-bold uppercase tracking-wider text-white/65">{{ $package['name'] }}</span>
                    <p class="mt-5 text-2xl font-extrabold tracking-[-.05em]">{{ $package['price'] }}</p>
                    <p class="mt-3 min-h-12 text-sm leading-5 text-white/70">{{ $package['note'] }}</p>
                    <a href="{{ route('catalog') }}" class="mt-5 inline-flex text-sm font-bold text-white hover:underline">Lihat detail →</a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="nx-section nx-section-soft">
    <div class="nx-container">
        <div class="nx-section-heading">
            <span class="nx-kicker">Belajar tanpa biaya</span>
            <h2>Pengetahuan digital, dibuat mudah diikuti.</h2>
            <p>Panduan praktis berbasis teks untuk membantu Anda membangun dan merawat produk digital.</p>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @foreach($tutorials as $tutorial)
                <a href="{{ route('content.read', ['type' => 'tutorial', 'slug' => $tutorial['slug']]) }}" class="nx-card nx-card-hover block p-6">
                    <span class="inline-flex rounded-full bg-[#fff1f1] px-3 py-1 text-xs font-bold text-[#a80000]">{{ $tutorial['category'] }}</span>
                    <h3 class="mt-4 text-lg font-bold leading-snug tracking-[-.03em] text-slate-900">{{ $tutorial['title'] }}</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $tutorial['description'] }}</p>
                    <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-[#a80000]">Baca panduan <span aria-hidden="true">→</span></span>
                </a>
            @endforeach
        </div>
        <div class="mt-7"><a href="{{ route('tutorials') }}" class="text-sm font-bold text-[#a80000] hover:underline">Lihat semua tutorial →</a></div>
    </div>
</section>

<section class="nx-section">
    <div class="nx-container">
        <div class="nx-section-heading">
            <span class="nx-kicker">Produk digital</span>
            <h2>Mulai lebih cepat dengan perangkat siap pakai.</h2>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @foreach($products as $product)
                @php
                    $productMessage = implode("\n", [
                        'Halo Nusanext, saya tertarik dengan produk digital ' . $product['title'] . '.',
                        'Kategori: ' . $product['category'],
                        'Estimasi harga: ' . $product['price'],
                        'Catatan/pertanyaan: ',
                    ]);
                @endphp
                <article class="nx-card nx-card-hover p-6">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#e9f8f0] text-[#008943]"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A1.5 1.5 0 015.5 4h13A1.5 1.5 0 0120 5.5v13a1.5 1.5 0 01-1.5 1.5h-13A1.5 1.5 0 014 18.5v-13zM8 8h8m-8 4h8m-8 4h4"/></svg></span>
                    <p class="mt-5 text-[.68rem] font-extrabold uppercase tracking-[.14em] text-[#a80000]">{{ $product['category'] }}</p>
                    <h3 class="mt-2 text-lg font-bold text-slate-900">{{ $product['title'] }}</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $product['description'] }}</p>
                    <div class="mt-5 flex items-center justify-between gap-3">
                        <span class="font-bold text-slate-900">{{ $product['price'] }}</span>
                        <a href="https://wa.me/{{ $number }}?text={{ rawurlencode($productMessage) }}" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-[#00a653]">Pesan ↗</a>
                    </div>
                </article>
            @endforeach
        </div>
        <a href="{{ route('products') }}" class="mt-7 inline-flex text-sm font-bold text-[#a80000] hover:underline">Jelajahi semua produk →</a>
    </div>
</section>

<section class="nx-section nx-section-soft">
    <div class="nx-container">
        <div class="flex flex-wrap items-end justify-between gap-5">
            <div class="nx-section-heading mb-8">
                <span class="nx-kicker">Pilihan karya</span>
                <h2>Digital experiences, built with purpose.</h2>
            </div>
            <a href="{{ route('portfolio') }}" class="mb-9 text-sm font-bold text-[#a80000] hover:underline">Lihat portofolio <span aria-hidden="true">↗</span></a>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @foreach($projects as $project)
                <a href="{{ route('portofolio.detail', ['slug' => $project['slug']]) }}" class="nx-project-teaser nx-card-hover group block overflow-hidden rounded-2xl border border-[#e5e8eb] bg-white p-3">
                    <div class="nx-project-art flex h-48 items-end overflow-hidden rounded-xl p-5">
                        <div class="w-full rounded-t-xl border border-white/70 bg-white/90 p-3 shadow-xl backdrop-blur">
                            <div class="flex gap-1.5"><span class="h-2 w-2 rounded-full bg-[#a80000]"></span><span class="h-2 w-2 rounded-full bg-slate-200"></span><span class="h-2 w-2 rounded-full bg-slate-200"></span></div>
                            <div class="mt-4 grid grid-cols-[1.3fr_.7fr] gap-2"><div class="h-12 rounded-lg bg-[#fff1f1]"></div><div class="space-y-2"><div class="h-4 rounded bg-slate-100"></div><div class="h-4 rounded bg-[#e9f8f0]"></div></div></div>
                        </div>
                    </div>
                    <div class="flex items-end justify-between gap-3 px-3 pb-3 pt-5">
                        <div><p class="text-[.68rem] font-extrabold uppercase tracking-[.14em] text-[#a80000]">{{ $project['category'] }}</p><h3 class="mt-1.5 font-bold text-slate-900">{{ $project['title'] }}</h3></div>
                        <span class="text-xl text-slate-300 transition group-hover:translate-x-1 group-hover:text-[#a80000]">↗</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="nx-section">
    <div class="nx-container">
        <div class="mx-auto max-w-3xl text-center">
            <span class="nx-kicker">Kepercayaan dibangun bersama</span>
            <h2 class="mt-4 text-4xl font-extrabold tracking-[-.06em] text-slate-900">Cerita dari para mitra kami.</h2>
        </div>
        <div class="mt-9 grid gap-4 md:grid-cols-3">
            @forelse($testimonials as $testimonial)
                <blockquote class="nx-card p-6">
                    <p class="text-base leading-7 text-slate-700">“{{ $testimonial['description'] }}”</p>
                    <footer class="mt-5 border-t border-slate-100 pt-4 text-sm font-bold text-slate-900">{{ $testimonial['price'] }}<span class="mt-1 block text-xs font-medium text-slate-500">{{ $testimonial['category'] }}</span></footer>
                </blockquote>
            @empty
                <div class="nx-empty md:col-span-3">Testimoni klien akan ditampilkan di sini setelah mendapat persetujuan publikasi.</div>
            @endforelse
        </div>
    </div>
</section>

<section class="nx-bottom-cta">
    <div class="nx-container flex flex-col items-start justify-between gap-7 py-12 md:flex-row md:items-center md:py-16">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-[.16em] text-white/70">Punya ide yang ingin diwujudkan?</span>
            <h2 class="mt-3 max-w-2xl text-3xl font-extrabold tracking-[-.05em] text-white sm:text-4xl">Mari bangun solusi digital yang tepat untuk Anda.</h2>
        </div>
        <a href="{{ route('contact') }}" class="nx-button shrink-0 bg-white text-[#990000] hover:bg-[#fff3f3]">Mulai konsultasi <span aria-hidden="true">↗</span></a>
    </div>
</section>
@endsection

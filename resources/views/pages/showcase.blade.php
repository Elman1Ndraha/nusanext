@extends('components.layout')

@section('title', $title . ' | Nusanext')
@section('meta_description', $description)

@section('content')
@php
    $number = preg_replace('/\D+/', '', \App\Services\PageContentManager::get('home', 'whatsapp_number', '+62895321348641'));
    $categories = $items->pluck('category')->filter()->unique()->values();
    $isTutorial = ($contentType ?? null) === 'tutorial';
    $showFilters = in_array($kind, ['katalog website', 'produk digital', 'tutorial gratis', 'artikel'], true);
@endphp

<section class="nx-page-intro bg-[#f9fafb]">
    <div class="nx-container py-14 sm:py-20">
        <span class="nx-kicker">{{ $eyebrow }}</span>
        <h1 class="mt-5 max-w-4xl text-4xl font-extrabold leading-[1.05] tracking-[-.065em] text-[#990000] sm:text-5xl lg:text-6xl">{{ $title }}</h1>
        <p class="mt-5 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg">{{ $description }}</p>
        @if($kind === 'katalog website')
            <div class="mt-7 flex flex-wrap gap-2 text-xs font-semibold text-slate-500">
                <span class="rounded-full border border-slate-200 bg-white px-3 py-1.5">Cepat disesuaikan</span>
                <span class="rounded-full border border-slate-200 bg-white px-3 py-1.5">Responsif</span>
                <span class="rounded-full border border-slate-200 bg-white px-3 py-1.5">Siap dikembangkan</span>
            </div>
        @endif
    </div>
</section>

<section class="nx-section">
    <div class="nx-container" data-showcase>
        @if($showFilters)
            <div class="mb-8 space-y-4">
                @if($isTutorial)
                    <label class="relative block max-w-xl">
                        <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path stroke-linecap="round" d="m16 16 4 4"/></svg>
                        <input type="search" data-content-search class="nx-input pl-12" placeholder="Cari tutorial, teknologi, atau topik..." aria-label="Cari tutorial">
                    </label>
                @endif
                <div class="flex gap-2 overflow-x-auto pb-2" role="group" aria-label="Filter {{ $title }}">
                    <button type="button" class="nx-filter is-active" data-filter-value="all" aria-pressed="true">Semua</button>
                    @foreach($categories as $category)
                        <button type="button" class="nx-filter" data-filter-value="{{ \Illuminate\Support\Str::slug($category) }}" aria-pressed="false">{{ $category }}</button>
                    @endforeach
                </div>
            </div>
        @endif

        @if($isTutorial && $items->isNotEmpty())
            @php
                $featured = $items->first();
                $sideArticles = $items->slice(1, 3);
                $moreArticles = $items->slice(4);
            @endphp
            <div class="grid gap-5 lg:grid-cols-[1.05fr_.95fr]">
                <article data-showcase-card data-category="{{ \Illuminate\Support\Str::slug($featured['category'] ?? '') }}" class="nx-tutorial-feature nx-card nx-card-hover overflow-hidden">
                    <div class="nx-tutorial-art relative flex min-h-[300px] items-center justify-center overflow-hidden p-8">
                        <div class="absolute inset-0 opacity-40" aria-hidden="true"></div>
                        <div class="relative z-10 w-full max-w-[410px] rounded-xl border border-white/80 bg-white/95 p-4 shadow-2xl">
                            <div class="flex items-center gap-1.5 border-b border-slate-100 pb-3"><span class="h-2 w-2 rounded-full bg-[#a80000]"></span><span class="h-2 w-2 rounded-full bg-slate-200"></span><span class="h-2 w-2 rounded-full bg-slate-200"></span><span class="ml-auto text-[.62rem] font-semibold text-slate-400">portfolio.blade.php</span></div>
                            <div class="mt-4 space-y-2 font-mono text-[.68rem] leading-5">
                                <p><span class="text-[#a80000]">&lt;section</span> <span class="text-[#008943]">class</span>=<span class="text-amber-700">"portfolio"</span><span class="text-[#a80000]">&gt;</span></p>
                                <p class="pl-4 text-slate-500">&lt;h1&gt;Build your next idea&lt;/h1&gt;</p>
                                <p class="pl-4"><span class="text-[#a80000]">&lt;ProjectGrid</span> <span class="text-[#008943]">responsive</span> <span class="text-[#a80000]">/&gt;</span></p>
                                <p><span class="text-[#a80000]">&lt;/section&gt;</span></p>
                            </div>
                            <div class="mt-4 grid grid-cols-3 gap-2"><div class="h-12 rounded-lg bg-[#fff0f0]"></div><div class="h-12 rounded-lg bg-[#e7f7ee]"></div><div class="h-12 rounded-lg bg-slate-100"></div></div>
                        </div>
                        <span class="absolute bottom-5 right-5 text-5xl opacity-30">✳</span>
                    </div>
                    <div class="p-6 sm:p-8">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-[#fff1f1] px-3 py-1 text-xs font-bold text-[#a80000]">{{ $featured['category'] }}</span>
                            <span class="text-xs font-medium text-slate-500">{{ $featured['read_minutes'] ?? 12 }} menit baca</span>
                        </div>
                        <h2 class="mt-4 text-2xl font-extrabold leading-tight tracking-[-.045em] text-slate-900 sm:text-3xl">{{ $featured['title'] }}</h2>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ $featured['description'] }}</p>
                        <a href="{{ route('content.read', ['type' => $contentType, 'slug' => $featured['slug']]) }}" class="nx-button nx-button-red mt-6">Pelajari Sekarang <span aria-hidden="true">→</span></a>
                    </div>
                </article>
                <div class="flex flex-col gap-4">
                    @foreach($sideArticles as $article)
                        <article data-showcase-card data-category="{{ \Illuminate\Support\Str::slug($article['category'] ?? '') }}" class="nx-card nx-card-hover flex flex-1 items-center gap-4 p-4 sm:p-5">
                            <div class="nx-tutorial-thumb flex h-20 w-20 shrink-0 items-center justify-center rounded-xl text-2xl font-bold text-[#a80000]">
                                @if($loop->first) <span class="text-[#008943]">⌘</span> @elseif($loop->iteration === 2) <span>JS</span> @else <span class="text-slate-600">DB</span> @endif
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2"><span class="text-[.65rem] font-extrabold uppercase tracking-wider text-[#a80000]">{{ $article['category'] }}</span><span class="text-[.65rem] text-slate-400">{{ $article['read_minutes'] ?? 8 }} min</span></div>
                                <h3 class="mt-2 line-clamp-2 text-sm font-bold leading-5 text-slate-900 sm:text-base">{{ $article['title'] }}</h3>
                                <a href="{{ route('content.read', ['type' => $contentType, 'slug' => $article['slug']]) }}" class="mt-2 inline-flex text-xs font-bold text-[#a80000]">Baca panduan →</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
            @if($moreArticles->isNotEmpty())
                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($moreArticles as $item)
                        @include('components.showcase-card', ['item' => $item, 'kind' => $kind, 'contentType' => $contentType, 'number' => $number])
                    @endforeach
                </div>
            @endif
        @elseif($items->isNotEmpty())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($items as $index => $item)
                    @include('components.showcase-card', ['item' => $item, 'kind' => $kind, 'contentType' => $contentType ?? null, 'number' => $number, 'isFeatured' => $index === 0])
                @endforeach
            </div>
        @else
            <div class="nx-empty">
                <p class="font-bold text-slate-900">Konten sedang disiapkan.</p>
                <p class="mt-2 text-sm">Hubungi kami untuk mendapatkan informasi lebih lanjut.</p>
            </div>
        @endif
        <p data-empty-state class="nx-empty mt-6 hidden">Tidak ada konten yang cocok. Coba kata kunci atau kategori lain.</p>
        @if(!$isTutorial)
            <div class="mt-12 rounded-2xl border border-[#f1dede] bg-[#fffafa] px-6 py-7 text-center sm:px-10">
                <p class="text-lg font-bold tracking-[-.03em] text-slate-900">Butuh rekomendasi yang lebih sesuai?</p>
                <p class="mt-2 text-sm text-slate-600">Ceritakan kebutuhan Anda, tim Nusanext siap membantu.</p>
                <a href="https://wa.me/{{ $number }}?text={{ rawurlencode('Halo Nusanext, saya ingin berkonsultasi tentang ' . $kind . '.') }}" target="_blank" rel="noopener noreferrer" class="nx-button nx-button-green mt-5">Konsultasi via WhatsApp <span aria-hidden="true">↗</span></a>
            </div>
        @endif
    </div>
</section>
@endsection

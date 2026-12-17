@extends('components.layout')

@section('title', 'Portofolio Proyek | Nusanext')
@section('meta_description', 'Jelajahi portofolio website, e-commerce, sistem informasi, dan aplikasi web yang dirancang Nusanext untuk kebutuhan bisnis.')
@section('canonical_url', rtrim(config('app.url'), '/') . route('portfolio', [], false))

@section('content')
@php
    $number = preg_replace('/\D+/', '', \App\Services\PageContentManager::get('home', 'whatsapp_number', '+62895321348641'));
    $projects = [
        ['slug' => 'porto-1', 'title' => 'Dashboard Management', 'category' => 'Sistem Informasi', 'description' => 'Dashboard bisnis untuk memantau data, transaksi, dan aktivitas.', 'accent' => 'red'],
        ['slug' => 'porto-2', 'title' => 'Online Store', 'category' => 'E-Commerce', 'description' => 'Toko online modern dengan katalog produk dan keranjang belanja.', 'accent' => 'green'],
        ['slug' => 'porto-3', 'title' => 'Startup Landing Page', 'category' => 'Company Profile', 'description' => 'Landing page startup yang dirancang untuk memperkenalkan produk.', 'accent' => 'slate'],
        ['slug' => 'porto-4', 'title' => 'Bookly — Booking System', 'category' => 'Web App', 'description' => 'Sistem pemesanan dan appointment untuk mengatur jadwal layanan.', 'accent' => 'blue'],
        ['slug' => 'porto-5', 'title' => 'FinTrack', 'category' => 'Dashboard Admin', 'description' => 'Dashboard keuangan pribadi untuk memantau saldo dan transaksi.', 'accent' => 'dark'],
    ];
    $managedProjects = \App\Services\ShowcaseCatalog::items('portfolio');
    if ($managedProjects->isNotEmpty()) {
        $projects = array_merge($managedProjects->map(fn ($project) => [
            'slug' => $project['slug'],
            'title' => $project['title'],
            'category' => $project['category'] ?? 'Web App',
            'description' => $project['description'],
            'image_url' => $project['image_url'] ?? null,
            'technologies' => $project['technologies'] ?? [],
            'demo_url' => $project['demo_url'] ?? null,
            'features' => $project['features'] ?? [],
            'accent' => 'red',
        ])->all(), $projects);
    }
    $projectCategories = collect($projects)->pluck('category')->filter()->unique()->values();
@endphp

<section class="nx-page-intro bg-[#f9fafb]">
    <div class="nx-container py-14 sm:py-20">
        <a href="{{ route('home') }}" class="mb-8 inline-flex text-sm font-bold text-[#a80000] hover:underline">← Back to Home</a>
        <span class="nx-kicker mt-2">Karya pilihan Nusanext</span>
        <h1 class="mt-5 max-w-4xl text-4xl font-extrabold leading-tight tracking-[-.065em] text-[#990000] sm:text-5xl lg:text-6xl">Portofolio Proyek</h1>
        <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">Hasil karya dan studi kasus dari proyek yang kami rancang untuk memecahkan kebutuhan nyata.</p>
    </div>
</section>

<section class="nx-section">
    <div class="nx-container" data-showcase>
        <div class="mb-8 flex gap-2 overflow-x-auto pb-2" role="group" aria-label="Filter portofolio">
            <button type="button" class="nx-filter is-active" data-filter-value="all" aria-pressed="true">Semua</button>
            @foreach($projectCategories as $category)
                <button type="button" class="nx-filter" data-filter-value="{{ \Illuminate\Support\Str::slug($category) }}" aria-pressed="false">{{ $category }}</button>
            @endforeach
            @unless($projectCategories->contains('Custom'))
                <button type="button" class="nx-filter" data-filter-value="custom" aria-pressed="false">Custom</button>
            @endunless
        </div>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach($projects as $project)
                @php
                    $accentClass = match($project['accent'] ?? 'red') {
                        'green' => 'nx-project-preview-green',
                        'slate' => 'nx-project-preview-slate',
                        'blue' => 'nx-project-preview-blue',
                        'dark' => 'nx-project-preview-dark',
                        default => 'nx-project-preview-red',
                    };
                    $projectMessage = "Halo Nusanext, saya ingin diskusi proyek serupa dengan {$project['title']} ({$project['category']}).";
                @endphp
                <article data-showcase-card data-category="{{ \Illuminate\Support\Str::slug($project['category']) }}" class="nx-card nx-card-hover flex h-full flex-col overflow-hidden">
                    <div class="nx-project-preview {{ $accentClass }}">
                        @if(!empty($project['image_url']))
                            <img src="{{ $project['image_url'] }}" alt="Screenshot proyek {{ $project['title'] }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
                        @else
                            <div class="nx-project-window">
                                <div class="nx-project-window-bar"><span></span><span></span><span></span><i></i></div>
                                <div class="nx-project-window-body">
                                    <aside><b></b><span></span><span></span><span></span></aside>
                                    <div class="nx-project-dashboard">
                                        <div class="nx-project-metric-row"><i></i><i></i><i></i></div>
                                        <div class="nx-project-chart"><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
                                        <div class="nx-project-table"><i></i><i></i><i></i></div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <span class="nx-project-category">{{ $project['category'] }}</span>
                    </div>
                    <div class="flex flex-1 flex-col p-5 sm:p-6">
                        <h2 class="text-xl font-bold tracking-[-.035em] text-slate-900">{{ $project['title'] }}</h2>
                        <p class="mt-2 flex-1 text-sm leading-6 text-slate-600">{{ $project['description'] }}</p>
                        @if(!empty($project['technologies']))
                            <div class="mt-4 flex flex-wrap gap-1.5">
                                @foreach($project['technologies'] as $technology)
                                    <span class="rounded-md bg-slate-100 px-2 py-1 text-[.68rem] font-semibold text-slate-600">{{ $technology }}</span>
                                @endforeach
                            </div>
                        @endif
                        <div class="mt-5 grid gap-2 border-t border-slate-100 pt-4">
                            <a href="{{ !empty($project['demo_url']) ? $project['demo_url'] : route('portofolio.detail', ['slug' => $project['slug']]) }}" @if(!empty($project['demo_url'])) target="_blank" rel="noopener noreferrer" @endif class="nx-button nx-button-red w-full" aria-label="Live Show {{ $project['title'] }}">Live Show · Lihat Demo <span aria-hidden="true">↗</span></a>
                            @if(!empty($project['features']))
                                <p class="text-xs leading-5 text-slate-500">{{ implode(' · ', array_slice($project['features'], 0, 3)) }}</p>
                            @endif
                            <a href="https://wa.me/{{ $number }}?text={{ rawurlencode($projectMessage) }}" target="_blank" rel="noopener noreferrer" class="text-center text-xs font-bold text-[#a80000] hover:underline">Konsultasi proyek serupa</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection

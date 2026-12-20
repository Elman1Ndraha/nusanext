@php
    $features = is_array($item['features'] ?? null) ? $item['features'] : [];
    $technologies = is_array($item['technologies'] ?? null) ? $item['technologies'] : [];
    $category = $item['category'] ?? $kind;
    $isEditorial = in_array($kind, ['tutorial gratis', 'artikel'], true);
    $demoUrl = $item['demo_url'] ?? null;
    $message = implode("\n", [
        'Halo Nusanext, saya tertarik dengan ' . $kind . '.',
        'Nama: ' . $item['title'],
        'Kategori: ' . $category,
        'Estimasi harga: ' . ($item['price'] ?? 'Mohon informasi'),
        'Catatan/pertanyaan: ',
    ]);
@endphp
<article data-showcase-card data-category="{{ \Illuminate\Support\Str::slug($category) }}" class="nx-card nx-card-hover flex h-full flex-col overflow-hidden">
    @php
        $imageUrl = $item['image_url'] ?? null;
        if (is_string($imageUrl) && str_starts_with($imageUrl, '/images/')) {
            $imageUrl = asset('images/' . rawurlencode(basename($imageUrl)));
        }
    @endphp
    <div class="nx-preview group relative">
        @if(!empty($imageUrl))
            <img src="{{ $imageUrl }}" alt="Tampilan katalog {{ $item['title'] }}" class="absolute inset-0 h-full w-full object-cover object-top" loading="lazy">
        @else
            <div class="nx-preview-window relative z-10 transition-transform duration-300 group-hover:scale-[1.025]">
                <div class="nx-preview-toolbar">
                    <span></span><span></span><span></span>
                    <div class="ml-auto h-1.5 w-12 rounded-full bg-slate-100"></div>
                </div>
                <div class="nx-preview-content">
                    <div class="space-y-2">
                        <div class="h-2 w-1/2 rounded bg-[#a80000]"></div>
                        <div class="h-2 w-4/5 rounded bg-slate-200"></div>
                        <div class="nx-preview-block is-accent"></div>
                    </div>
                    <div class="space-y-2">
                        <div class="nx-preview-block"></div>
                        <div class="nx-preview-block"></div>
                        <div class="h-7 rounded-lg bg-[#e8f7ef]"></div>
                    </div>
                </div>
            </div>
        @endif
        <span class="absolute bottom-3 left-3 z-20 rounded-full border border-white/80 bg-white/90 px-3 py-1 text-[.68rem] font-bold text-[#a80000] shadow-sm">{{ $category }}</span>
        @if(($kind === 'katalog website') && !empty($isFeatured))
            <span class="absolute right-3 top-3 z-20 rounded-full bg-[#a80000] px-3 py-1 text-[.65rem] font-extrabold uppercase tracking-wider text-white">Best seller</span>
        @endif
    </div>
    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <h2 class="text-xl font-bold leading-snug tracking-[-.035em] text-slate-900">{{ $item['title'] }}</h2>
        <p class="mt-2 flex-1 text-sm leading-6 text-slate-600">{{ $item['description'] }}</p>

        @if($features)
            <ul class="mt-4 space-y-2 text-sm text-slate-600">
                @foreach($features as $feature)
                    <li class="flex items-start gap-2"><span class="mt-0.5 font-bold text-[#00b259]">✓</span><span>{{ $feature }}</span></li>
                @endforeach
            </ul>
        @endif

        @if($technologies)
            <div class="mt-4 flex flex-wrap gap-1.5">
                <span class="mr-1 self-center text-[.68rem] font-semibold text-slate-500">Teknologi:</span>
                @foreach($technologies as $technology)
                    <span class="rounded-md bg-slate-100 px-2 py-1 text-[.68rem] font-semibold text-slate-600">{{ $technology }}</span>
                @endforeach
            </div>
        @endif

        @if($isEditorial)
            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs font-semibold text-slate-500">
                <span>{{ $item['read_minutes'] ?? 5 }} menit baca</span>
                <span>Artikel teks</span>
            </div>
            <a href="{{ route('content.read', [$contentType, $item['slug']]) }}" class="nx-button nx-button-red mt-4 w-full">Pelajari Sekarang <span aria-hidden="true">→</span></a>
        @else
            <div class="mt-5 flex items-end justify-between gap-3 border-t border-slate-100 pt-4">
                <div>
                    <span class="block text-[.65rem] font-semibold uppercase tracking-wider text-slate-400">{{ $kind === 'katalog website' ? 'Estimasi harga' : 'Harga / estimasi' }}</span>
                    <span class="mt-1 block font-extrabold tracking-[-.02em] text-slate-900">{{ $item['price'] ?? 'Hubungi kami' }}</span>
                </div>
                @if($kind === 'katalog website')
                    <a href="{{ $demoUrl ?: 'https://wa.me/' . $number . '?text=' . rawurlencode('Halo Nusanext, saya ingin melihat demo ' . $item['title'] . '.') }}" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-[#a80000] hover:underline">{{ $demoUrl ? 'Demo Live ↗' : 'Minta demo ↗' }}</a>
                @endif
            </div>
            <a href="https://wa.me/{{ $number }}?text={{ rawurlencode($message) }}" target="_blank" rel="noopener noreferrer" class="nx-button nx-button-green mt-4 w-full">
                {{ $kind === 'produk digital' ? 'Beli via WhatsApp' : 'Pesan via WhatsApp' }} <span aria-hidden="true">↗</span>
            </a>
        @endif
    </div>
</article>

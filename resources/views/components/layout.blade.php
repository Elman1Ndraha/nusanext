<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    @php
        $seoTitle = trim($__env->yieldContent('title', 'Nusanext — Digital Agency & Product Studio'));
        $seoDescription = \Illuminate\Support\Str::limit(strip_tags(trim($__env->yieldContent('meta_description', config('seo.default_description')))), 160, '');
        $seoCanonicalPath = '/' . ltrim(request()->path(), '/');
        $seoCanonical = trim($__env->yieldContent('canonical_url', rtrim(config('app.url'), '/') . $seoCanonicalPath));
        $seoImage = trim($__env->yieldContent('meta_image', rtrim(config('app.url'), '/') . '/logon.png'));
        $seoType = trim($__env->yieldContent('og_type', 'website'));
        $seoRobots = trim($__env->yieldContent('meta_robots', 'index, follow, max-image-preview:large'));
        $organizationSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'Nusanext',
            'url' => rtrim(config('app.url'), '/'),
            'logo' => rtrim(config('app.url'), '/') . '/logon.png',
            'description' => $seoDescription,
        ];
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="{{ $seoCanonical }}">
    <meta property="og:type" content="{{ $seoType }}">
    <meta property="og:site_name" content="Nusanext">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:alt" content="Nusanext — Digital Agency & Product Studio">
    <meta property="og:locale" content="id_ID">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    @if(config('seo.google_site_verification'))
        <meta name="google-site-verification" content="{{ config('seo.google_site_verification') }}">
    @endif
    <script type="application/ld+json">
        {!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
    </script>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-900">
    @php
        $layoutWhatsAppNumber = preg_replace('/\D+/', '', \App\Services\PageContentManager::get('home', 'whatsapp_number', '+62895321348641'));
        $layoutWhatsAppMessage = 'Halo Nusanext, saya ingin berkonsultasi.';
    @endphp

    @include('components.header')

    <main class="min-h-screen pt-20">
        @yield('content')
    </main>

    @include('components.footer')

    <a href="https://wa.me/{{ $layoutWhatsAppNumber }}?text={{ rawurlencode($layoutWhatsAppMessage) }}" data-whatsapp-number="{{ $layoutWhatsAppNumber }}" data-whatsapp-message="{{ $layoutWhatsAppMessage }}" target="_blank" rel="noopener noreferrer" class="nx-button nx-button-green nx-wa-float" aria-label="Konsultasi melalui WhatsApp">
        <svg class="h-5 w-5" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
            <path d="M16 .4C7.2.4.4 7.2.4 16c0 2.8.7 5.4 2 7.7L0 32l8.5-2.3c2.2 1.2 4.7 1.9 7.5 1.9 8.8 0 15.6-6.8 15.6-15.6S24.8.4 16 .4zm0 28.5c-2.4 0-4.6-.6-6.6-1.7l-.5-.3-5 1.3 1.3-4.9-.3-.5c-1.2-2-1.8-4.3-1.8-6.8 0-7.2 5.8-13 13-13s13 5.8 13 13-5.8 13-13 13zm7.1-9.7c-.4-.2-2.3-1.1-2.7-1.2-.4-.1-.6-.2-.9.2-.3.4-1 1.2-1.3 1.4-.2.2-.5.3-.9.1-.4-.2-1.8-.7-3.4-2.2-1.2-1.1-2-2.5-2.2-2.9-.2-.4 0-.6.2-.8.2-.2.4-.5.6-.7.2-.2.3-.4.4-.6.1-.2 0-.5 0-.7 0-.2-.9-2.1-1.2-2.9-.3-.7-.6-.6-.9-.6h-.8c-.3 0-.7.1-1 .5-.3.4-1.4 1.3-1.4 3.1 0 1.8 1.4 3.5 1.6 3.8.2.2 2.7 4.1 6.5 5.8.9.4 1.6.6 2.2.8.9.3 1.7.3 2.3.2.7-.1 2.3-.9 2.6-1.7.3-.8.3-1.5.2-1.7-.1-.2-.4-.3-.8-.5z"/>
        </svg>
        <span class="hidden sm:inline">WhatsApp Kami</span>
    </a>
</body>
</html>

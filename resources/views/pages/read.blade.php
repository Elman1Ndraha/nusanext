@extends('components.layout')

@section('title', $item['title'] . ' | Nusanext')
@section('meta_description', $item['description'] ?? $item['title'])
@section('og_type', 'article')

@section('content')
@php $isTutorial = $type === 'tutorial'; @endphp
<section class="nx-page-intro bg-[#f9fafb]">
    <div class="nx-container py-12 sm:py-16">
        <a href="{{ $isTutorial ? route('tutorials') : route('blog') }}" class="mb-8 inline-flex text-sm font-bold text-[#a80000] hover:underline">← Kembali ke {{ $isTutorial ? 'Tutorial Gratis' : 'Artikel & Blog' }}</a>
        <div class="max-w-3xl">
            <span class="nx-kicker">{{ $item['category'] }}</span>
            <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-[-.06em] text-[#990000] sm:text-5xl">{{ $item['title'] }}</h1>
            <p class="mt-5 text-lg leading-8 text-slate-600">{{ $item['description'] }}</p>
            <div class="mt-5 flex flex-wrap items-center gap-3 text-xs font-semibold text-slate-500">
                <span class="rounded-full bg-[#e9f8f0] px-3 py-1.5 text-[#008943]">{{ $isTutorial ? 'Panduan teks gratis' : 'Artikel gratis' }}</span>
                <span>{{ $item['read_minutes'] ?? 5 }} menit baca</span>
            </div>
        </div>
    </div>
</section>
<article class="nx-container nx-container-narrow py-12 sm:py-16">
    <div class="nx-article-content whitespace-pre-line text-base leading-8 text-slate-700">{{ $item['body'] ?? $item['description'] }}</div>
    <aside class="mt-12 flex flex-col items-start justify-between gap-5 rounded-2xl border border-[#f1dede] bg-[#fffafa] p-6 sm:flex-row sm:items-center sm:p-8">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Ingin menerapkan ini di proyek Anda?</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Diskusikan kebutuhan website dan sistem digital bersama tim Nusanext.</p>
        </div>
        <a href="{{ route('contact') }}" class="nx-button nx-button-green shrink-0">Konsultasi gratis <span aria-hidden="true">↗</span></a>
    </aside>
</article>
@endsection

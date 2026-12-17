@extends('components.layout')

@section('title', $project->title . ' | Portofolio Nusanext')
@section('meta_description', $project->description)
@section('meta_image', $project->image_url ?: rtrim(config('app.url'), '/') . '/logon.png')
@section('og_type', 'article')
@section('canonical_url', rtrim(config('app.url'), '/') . route('portfolio.detail', ['slug' => $project->slug], false))

@section('content')
<section class="nx-page-intro bg-[#f9fafb]">
    <div class="nx-container py-12 sm:py-16">
        <a href="{{ route('portfolio') }}" class="mb-8 inline-flex text-sm font-bold text-[#a80000] hover:underline">← Kembali ke portofolio</a>
        <div class="max-w-3xl">
            <span class="nx-kicker">{{ $project->category }}</span>
            <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-[-.06em] text-[#990000] sm:text-5xl">{{ $project->title }}</h1>
            <p class="mt-5 text-lg leading-8 text-slate-600">{{ $project->description }}</p>
        </div>
    </div>
</section>
<article class="nx-container py-10 sm:py-14">
    <div class="overflow-hidden rounded-[1.4rem] border border-[#e5e8eb] bg-white">
        @if($project->image_url)
            <img src="{{ $project->image_url }}" alt="Screenshot proyek {{ $project->title }}" class="max-h-[34rem] w-full object-cover">
        @else
            <div class="nx-project-preview nx-project-preview-red min-h-[22rem]">
                <div class="nx-project-window max-w-3xl">
                    <div class="nx-project-window-bar"><span></span><span></span><span></span><i></i></div>
                    <div class="nx-project-window-body min-h-[17rem]">
                        <aside><b></b><span></span><span></span><span></span></aside>
                        <div class="nx-project-dashboard">
                            <div class="nx-project-metric-row"><i></i><i></i><i></i></div>
                            <div class="nx-project-chart"><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
                            <div class="nx-project-table"><i></i><i></i><i></i></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <div class="p-6 sm:p-10">
            <div class="grid gap-8 md:grid-cols-[1fr_auto]">
                <div>
                    <span class="nx-kicker">Studi kasus</span>
                    <h2 class="mt-4 text-2xl font-extrabold tracking-[-.045em] text-slate-900">Tantangan, solusi, dan pengalaman.</h2>
                    <p class="mt-3 max-w-2xl leading-7 text-slate-600">{{ $project->body ?: $project->description }}</p>
                    @if($project->technologies)
                        <div class="mt-5 flex flex-wrap gap-2">
                            @foreach($project->technologies as $technology)
                                <span class="rounded-md bg-slate-100 px-2.5 py-1.5 text-xs font-semibold text-slate-600">{{ $technology }}</span>
                            @endforeach
                        </div>
                    @endif
                    @if($project->features)
                        <ul class="mt-5 flex flex-wrap gap-2">
                            @foreach($project->features as $feature)<li class="rounded-full border border-[#e5e8eb] px-3 py-1.5 text-xs text-slate-600">{{ $feature }}</li>@endforeach
                        </ul>
                    @endif
                </div>
                <div class="flex flex-col gap-3 md:min-w-48">
                    @if($project->demo_url)
                        <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer" class="nx-button nx-button-red">Lihat Demo <span aria-hidden="true">↗</span></a>
                    @endif
                    <a href="{{ route('contact') }}" class="nx-button nx-button-outline">Konsultasi proyek serupa</a>
                </div>
            </div>
        </div>
    </div>
</article>
@endsection

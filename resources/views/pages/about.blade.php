@extends('components.layout')

@section('title', 'Tentang Kami | Nusanext')
@section('meta_description', 'Kenali Nusanext, tim digital agency yang mengembangkan website, aplikasi web, dan solusi teknologi untuk mendukung bisnis Anda.')

@section('content')
@php
    use App\Services\PageContentManager;
    $aboutImage = PageContentManager::get('about', 'about_image');
    $teamMembers = [
        ['name' => 'Gelisama Ndraha', 'call' => 'Elman', 'role' => 'Founder', 'bio' => 'Memimpin arah strategis dan visi pertumbuhan NusaNext.', 'image' => 'images/team/gelisama.jpg'],
        ['name' => 'Dewi Lestari', 'call' => 'Dewi', 'role' => 'Product Lead', 'bio' => 'Mengarahkan pengalaman produk dan inovasi layanan.', 'image' => 'images/team/dewi.jpg'],
        ['name' => 'Arief Rahman', 'call' => 'Arief', 'role' => 'Project Manager', 'bio' => 'Menjaga koordinasi tim dan memastikan proyek berjalan lancar.', 'image' => 'images/team/arief.jpg'],
        ['name' => 'Sinta Amelia', 'call' => 'Sinta', 'role' => 'UI/UX Designer', 'bio' => 'Merancang pengalaman visual yang menarik dan mudah digunakan.', 'image' => 'images/team/sinta.jpg'],
        ['name' => 'Bima Prasetyo', 'call' => 'Bima', 'role' => 'Frontend Developer', 'bio' => 'Mengembangkan antarmuka yang responsif dan modern.', 'image' => 'images/team/bima.jpg'],
    ];
@endphp

<section class="nx-page-intro bg-[#f9fafb]">
    <div class="nx-container py-14 sm:py-20">
        <span class="nx-kicker">Tentang Nusanext</span>
        <h1 class="mt-5 max-w-4xl text-4xl font-extrabold leading-tight tracking-[-.065em] text-[#990000] sm:text-5xl lg:text-6xl">{{ PageContentManager::get('about', 'about_heading') }}</h1>
        <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">{{ PageContentManager::get('about', 'about_description') }}</p>
    </div>
</section>

<section class="nx-section">
    <div class="nx-container grid items-center gap-12 lg:grid-cols-[.9fr_1.1fr]">
        <div class="nx-about-visual">
            @if($aboutImage)
                <img src="{{ asset('storage/' . $aboutImage) }}" alt="Tim Nusanext" class="relative z-10 h-full min-h-[360px] w-full rounded-[1.4rem] object-cover">
            @else
                <div class="relative z-10 flex min-h-[360px] flex-col justify-between overflow-hidden rounded-[1.4rem] bg-[#990000] p-8 text-white sm:p-10">
                    <span class="text-xs font-bold uppercase tracking-[.18em] text-white/65">Nusanext / Digital studio</span>
                    <div class="relative">
                        <span class="absolute -left-2 -top-14 text-[7rem] font-black leading-none text-white/10">nx</span>
                        <p class="relative text-3xl font-extrabold leading-tight tracking-[-.06em] sm:text-4xl">Make digital work<br>for your business.</p>
                        <p class="mt-4 max-w-xs text-sm leading-6 text-white/75">Strategi yang jernih. Teknologi yang tepat. Dampak yang terasa.</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs font-semibold text-white/75"><span class="h-2 w-2 rounded-full bg-[#00c853]"></span> Digital partner for what’s next</div>
                </div>
            @endif
            <div class="nx-about-stamp">Digital<br>by design</div>
        </div>
        <div>
            <span class="nx-kicker">Partner pertumbuhan digital</span>
            <h2 class="mt-4 text-3xl font-extrabold leading-tight tracking-[-.055em] text-slate-900 sm:text-4xl">Teknologi seharusnya membuat hal yang penting jadi lebih mudah.</h2>
            <p class="mt-5 leading-7 text-slate-600">{{ PageContentManager::get('about', 'about_paragraph_1') }}</p>
            <p class="mt-4 leading-7 text-slate-600">{{ PageContentManager::get('about', 'about_paragraph_2') }}</p>
            <p class="mt-4 leading-7 text-slate-600">{{ PageContentManager::get('about', 'about_paragraph_3') }}</p>

            <div class="mt-8 grid grid-cols-3 gap-3 border-t border-slate-200 pt-6">
                @foreach([1, 2, 3] as $stat)
                    <div>
                        <p class="text-2xl font-extrabold tracking-[-.05em] text-[#a80000] sm:text-3xl">{{ PageContentManager::get('about', 'about_stat_' . $stat . '_value') }}</p>
                        <p class="mt-1 text-xs leading-5 text-slate-500 sm:text-sm">{{ PageContentManager::get('about', 'about_stat_' . $stat . '_label') }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="nx-section nx-section-soft">
    <div class="nx-container">
        <div class="nx-section-heading">
            <span class="nx-kicker">Cara kami bekerja</span>
            <h2>Kolaborasi yang jelas. Eksekusi yang terarah.</h2>
            <p>Kami memadukan pemahaman bisnis, desain yang berpusat pada pengguna, dan teknologi yang sesuai kebutuhan.</p>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @foreach([
                ['number' => '01', 'title' => 'Fokus pada kebutuhan', 'text' => 'Memulai dengan memahami tantangan dan hasil yang ingin dicapai.'],
                ['number' => '02', 'title' => 'Solusi yang tepat', 'text' => 'Menyusun fitur dan teknologi sesuai skala serta alur kerja Anda.'],
                ['number' => '03', 'title' => 'Tumbuh bersama', 'text' => 'Mendampingi proses implementasi dan pengembangan berikutnya.'],
            ] as $value)
                <article class="nx-card p-6 sm:p-7">
                    <span class="text-xs font-extrabold tracking-[.16em] text-[#a80000]">{{ $value['number'] }}</span>
                    <h3 class="mt-5 text-xl font-bold tracking-[-.035em] text-slate-900">{{ $value['title'] }}</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $value['text'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="nx-section">
    <div class="nx-container">
        <div class="mx-auto mb-10 max-w-2xl text-center">
            <span class="nx-kicker">Kenali tim</span>
            <h2 class="mt-4 text-3xl font-extrabold tracking-[-.055em] text-slate-900 sm:text-4xl">Tim di balik Nusanext.</h2>
            <p class="mt-3 text-slate-600">Kolaborasi lintas keahlian untuk mengubah tantangan menjadi pengalaman digital.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($teamMembers as $member)
                @php $hasPhoto = file_exists(public_path($member['image'])); @endphp
                <article class="nx-card nx-card-hover flex items-center gap-4 p-5">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-[#fff1f1] text-lg font-extrabold text-[#a80000]">
                        @if($hasPhoto)
                            <img src="{{ asset($member['image']) }}" alt="{{ $member['name'] }}" class="h-full w-full object-cover" loading="lazy">
                        @else
                            {{ mb_substr($member['call'], 0, 1) }}
                        @endif
                    </div>
                    <div>
                        <p class="text-[.65rem] font-extrabold uppercase tracking-[.14em] text-[#a80000]">{{ $member['role'] }}</p>
                        <h3 class="mt-1 font-bold text-slate-900">{{ $member['name'] }}</h3>
                        <p class="mt-1 text-xs leading-5 text-slate-500">{{ $member['bio'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection

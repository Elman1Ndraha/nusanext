@extends('components.layout')

@section('title', 'Testimonial - NusaNext')
@section('meta_description', 'Baca pengalaman dan testimoni klien Nusanext tentang layanan website, sistem informasi, dan solusi digital.')

@section('content')
<!-- ============================================================
     💬 TESTIMONIAL PAGE - REVIEW DARI KLIEN
     Halaman testimonial dengan carousel otomatis review klien
     ============================================================ -->
{{-- =========================================================
    TESTIMONIAL SECTION
{{-- ========================================================= --}}
{{-- <section class="relative overflow-hidden bg-slate-950 py-20">
    <div class="absolute inset-0">
        <div class="absolute left-1/4 top-0 h-72 w-72 rounded-full bg-indigo-500/10 blur-3xl"></div>
        <div class="absolute right-1/4 bottom-0 h-72 w-72 rounded-full bg-purple-500/10 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">

        <div class="mx-auto max-w-2xl text-center">
            <span class="inline-flex rounded-full border border-indigo-400/20 bg-indigo-400/10 px-4 py-2 text-sm font-semibold text-indigo-300">
                Testimonials
            </span>

            <h2 class="mt-5 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                Apa Kata Mereka?
            </h2>

            <p class="mt-4 text-slate-400">
                Beberapa pengalaman dan pendapat dari orang-orang yang telah
                menggunakan layanan kami.
            </p>
        </div>

        {{-- Contoh testimonial
        <div class="mt-12 grid gap-6 md:grid-cols-3">

            <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                <div class="text-yellow-400">★★★★★</div>

                <p class="mt-4 text-sm leading-7 text-slate-300">
                    "Website yang dibuat sangat rapi dan mudah digunakan.
                    Proses pengerjaannya juga cukup cepat."
                </p>

                <div class="mt-6">
                    <p class="font-semibold text-white">Andi Pratama</p>
                    <p class="text-sm text-slate-500">Business Owner</p>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                <div class="text-yellow-400">★★★★★</div>

                <p class="mt-4 text-sm leading-7 text-slate-300">
                    "Desain modern, responsive, dan sangat membantu pekerjaan
                    sehari-hari."
                </p>

                <div class="mt-6">
                    <p class="font-semibold text-white">Rina Amelia</p>
                    <p class="text-sm text-slate-500">Marketing</p>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                <div class="text-yellow-400">★★★★★</div>

                <p class="mt-4 text-sm leading-7 text-slate-300">
                    "Sangat puas dengan hasil akhirnya. Sistemnya sederhana
                    tetapi terlihat profesional."
                </p>

                <div class="mt-6">
                    <p class="font-semibold text-white">Budi Santoso</p>
                    <p class="text-sm text-slate-500">Entrepreneur</p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- =========================================================
    LIVE PREVIEW PORTFOLIO
========================================================= --}}
<section id="portfolio" class="relative overflow-hidden bg-gray-50 py-10">
    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">

        {{-- Heading --}}
        <div class="mx-auto max-w-3xl text-center">

            <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-600">
                <span class="h-2 w-2 animate-pulse rounded-full bg-green-500"></span>
                Live Portfolio Preview
            </span>

            <h2 class="mt-5 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                Beberapa Project yang Pernah Dibuat
            </h2>

            <p class="mt-5 text-slate-600">
                Jelajahi beberapa contoh website dan aplikasi yang dibuat
                dengan pendekatan modern, responsive, dan user-friendly.
            </p>
        </div>


        {{-- Portfolio Grid --}}
        <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">


            {{-- PORTFOLIO 1 --}}
            <div class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-2xl">

                <div class="relative h-52 overflow-hidden bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500">

                    <div class="absolute inset-0 opacity-20">
                        <div class="absolute left-8 top-8 h-24 w-24 rounded-full bg-white blur-2xl"></div>
                        <div class="absolute bottom-5 right-8 h-32 w-32 rounded-full bg-white blur-3xl"></div>
                    </div>

                    <div class="absolute inset-0 flex items-center justify-center p-8">

                        <div class="w-full rounded-xl bg-white/95 p-4 shadow-2xl backdrop-blur transition duration-500 group-hover:scale-105">

                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-red-400"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-yellow-400"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-green-400"></span>
                            </div>

                            <div class="mt-4 grid grid-cols-3 gap-2">
                                <div class="h-14 rounded-lg bg-indigo-100"></div>
                                <div class="h-14 rounded-lg bg-purple-100"></div>
                                <div class="h-14 rounded-lg bg-pink-100"></div>
                            </div>

                        </div>

                    </div>

                    <div class="absolute right-4 top-4 rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                        Web App
                    </div>
                </div>

                <div class="p-6">

                    <h3 class="text-xl font-bold text-slate-900">
                        Dashboard Management
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Dashboard modern untuk mengelola data pengguna,
                        transaksi, statistik, dan aktivitas sistem.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-600">Laravel</span>
                        <span class="rounded-full bg-cyan-50 px-3 py-1 text-xs font-medium text-cyan-600">Tailwind</span>
                        <span class="rounded-full bg-yellow-50 px-3 py-1 text-xs font-medium text-yellow-600">MySQL</span>
                    </div>

                    <a href="{{ url('/portofolio/porto-1') }}"
                       class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-600">
                        Live Preview
                        <span>→</span>
                    </a>

                </div>
            </div>


            {{-- PORTFOLIO 2 --}}
            <div class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-2xl">

                <div class="relative h-52 overflow-hidden bg-gradient-to-br from-emerald-500 to-teal-700">

                    <div class="absolute inset-0 flex items-center justify-center">

                        <div class="relative h-36 w-64 rounded-xl bg-white p-4 shadow-2xl transition duration-500 group-hover:scale-105">

                            <div class="flex justify-between">
                                <div class="h-5 w-20 rounded bg-emerald-100"></div>
                                <div class="h-5 w-5 rounded-full bg-emerald-200"></div>
                            </div>

                            <div class="mt-5 h-10 rounded-lg bg-emerald-50"></div>

                            <div class="mt-3 grid grid-cols-2 gap-2">
                                <div class="h-5 rounded bg-emerald-100"></div>
                                <div class="h-5 rounded bg-teal-100"></div>
                            </div>

                        </div>

                    </div>

                    <div class="absolute right-4 top-4 rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                        E-Commerce
                    </div>

                </div>

                <div class="p-6">

                    <h3 class="text-xl font-bold text-slate-900">
                        Online Store
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Website toko online dengan katalog produk,
                        keranjang belanja dan sistem checkout.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-600">Laravel</span>
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-600">JavaScript</span>
                        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-600">MySQL</span>
                    </div>

                    <a href="{{ url('/portofolio/porto-2') }}"
                       class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-600">
                        Live Preview
                        <span>→</span>
                    </a>

                </div>
            </div>


            {{-- PORTFOLIO 3 --}}
            <div class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-2xl">

                <div class="relative h-52 overflow-hidden bg-gradient-to-br from-orange-500 to-red-600">

                    <div class="absolute inset-0 flex items-center justify-center">

                        <div class="w-64 rounded-xl bg-white p-4 shadow-2xl transition duration-500 group-hover:scale-105">

                            <div class="h-20 rounded-lg bg-gradient-to-r from-orange-100 to-red-100"></div>

                            <div class="mt-3 h-3 w-32 rounded bg-slate-200"></div>
                            <div class="mt-2 h-3 w-48 rounded bg-slate-100"></div>

                            <div class="mt-4 flex gap-2">
                                <div class="h-6 w-16 rounded bg-orange-200"></div>
                                <div class="h-6 w-16 rounded bg-red-200"></div>
                            </div>

                        </div>

                    </div>

                    <div class="absolute right-4 top-4 rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                        Landing Page
                    </div>

                </div>

                <div class="p-6">

                    <h3 class="text-xl font-bold text-slate-900">
                        Startup Landing Page
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Landing page modern untuk startup dengan fokus
                        conversion, CTA, dan responsive design.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full bg-cyan-50 px-3 py-1 text-xs font-medium text-cyan-600">Tailwind</span>
                        <span class="rounded-full bg-yellow-50 px-3 py-1 text-xs font-medium text-yellow-600">JavaScript</span>
                    </div>

                    <a href="{{ url('/portofolio/porto-3') }}"
                       class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-orange-600">
                        Live Preview
                        <span>→</span>
                    </a>

                </div>
            </div>


            {{-- PORTFOLIO 4 --}}
            <div class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-2xl">

                <div class="relative h-52 overflow-hidden bg-gradient-to-br from-blue-500 to-cyan-600">

                    <div class="absolute inset-0 flex items-center justify-center">

                        <div class="w-64 rounded-xl bg-white p-4 shadow-2xl transition duration-500 group-hover:scale-105">

                            <div class="flex gap-3">
                                <div class="h-12 w-12 rounded-full bg-blue-100"></div>

                                <div class="flex-1">
                                    <div class="h-3 w-24 rounded bg-slate-200"></div>
                                    <div class="mt-2 h-3 w-32 rounded bg-slate-100"></div>
                                </div>
                            </div>

                            <div class="mt-5 space-y-2">
                                <div class="h-8 rounded bg-blue-50"></div>
                                <div class="h-8 rounded bg-cyan-50"></div>
                            </div>

                        </div>

                    </div>

                    <div class="absolute right-4 top-4 rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                        Booking
                    </div>

                </div>

                <div class="p-6">

                    <h3 class="text-xl font-bold text-slate-900">
                        Booking System
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Sistem booking online untuk reservasi layanan,
                        jadwal, dan pengelolaan pelanggan.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-600">Laravel</span>
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-600">Alpine.js</span>
                        <span class="rounded-full bg-purple-50 px-3 py-1 text-xs font-medium text-purple-600">MySQL</span>
                    </div>

                    <a href="{{ url('/portofolio/porto-4') }}"
                       class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-600">
                        Live Preview
                        <span>→</span>
                    </a>

                </div>
            </div>


            {{-- PORTFOLIO 5 --}}
            <div class="group overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-500 hover:-translate-y-2 hover:shadow-2xl sm:col-span-2 lg:col-span-1">

                <div class="relative h-52 overflow-hidden bg-gradient-to-br from-violet-600 to-fuchsia-600">

                    <div class="absolute inset-0 flex items-center justify-center">

                        <div class="w-64 rounded-xl bg-white p-4 shadow-2xl transition duration-500 group-hover:scale-105">

                            <div class="flex justify-between">
                                <div class="h-5 w-24 rounded bg-violet-100"></div>
                                <div class="h-5 w-5 rounded bg-fuchsia-100"></div>
                            </div>

                            <div class="mt-5 grid grid-cols-3 gap-2">
                                <div class="h-16 rounded-lg bg-violet-100"></div>
                                <div class="h-16 rounded-lg bg-fuchsia-100"></div>
                                <div class="h-16 rounded-lg bg-purple-100"></div>
                            </div>

                        </div>

                    </div>

                    <div class="absolute right-4 top-4 rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                        Education
                    </div>

                </div>

                <div class="p-6">

                    <h3 class="text-xl font-bold text-slate-900">
                        Online Course Platform
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Platform pembelajaran online dengan course,
                        progress belajar, quiz, dan dashboard student.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-600">Laravel</span>
                        <span class="rounded-full bg-cyan-50 px-3 py-1 text-xs font-medium text-cyan-600">Tailwind</span>
                        <span class="rounded-full bg-yellow-50 px-3 py-1 text-xs font-medium text-yellow-600">JavaScript</span>
                    </div>

                    <a href="{{ url('/portofolio/porto-5') }}"
                       class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-violet-600">
                        Live Preview
                        <span>→</span>
                    </a>

                </div>
            </div>

        </div>
    </div>
</section>

     
<section id="testimonial" class="py-20 bg-gray-25">

        
<style>
@keyframes slideLeft {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

@keyframes slideRight {
    0% { transform: translateX(-50%); }
    100% { transform: translateX(0); }
}

.row-left {
    animation: slideLeft 35s linear infinite;
}

.row-right {
    animation: slideRight 35s linear infinite;
}

.testi-track {
    display: flex;
    gap: 2rem;
    width: max-content;
}

.card {
    min-width: 340px;
    background: white;
    padding: 2rem;
    border-radius: 16px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.06);
    flex-shrink: 0;
    transition: 0.3s ease;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 45px rgba(0,0,0,0.1);
}
</style>

@php use App\Services\PageContentManager; @endphp

<div class="max-w-7xl mx-auto px-6">

<div class="text-center mb-16">
    <h2 class="text-4xl font-bold mb-4 text-red-800">
        Apa Kata Klien NusaNext?
    </h2>
    <p class="text-gray-600">
        Kepercayaan mereka adalah prioritas kami
        {{ PageContentManager::get('testimonial', 'testimonial_description') }}
    </p>
</div>

<!-- ===== ROW 1 (KANAN → KIRI) ===== -->
<div class="overflow-hidden mb-12">
<div class="testi-track row-left">

<!-- 1 -->
    <div class="card ">
    <h4 class="font-bold text-lg">Randy Firmansyah</h4>
    <p class="text-sm text-gray-500 mb-3">CTO • Digital Agency Jakarta</p>
    <div class="text-yellow-400 mb-3">★★★★★</div>
    <p class="text-gray-600">Tim NusaNext membantu kami membangun sistem automation yang meningkatkan efisiensi operasional hingga 70%.</p>
    </div>

<!-- 2 -->
    <div class="card">
    <h4 class="font-bold text-lg">Sarah Wijaya</h4>
    <p class="text-sm text-gray-500 mb-3">Founder • E-Commerce Brand</p>
    <div class="text-yellow-400 mb-3">★★★★★</div>
    <p class="text-gray-600">Website dan sistem backend yang mereka bangun sangat stabil dan scalable untuk bisnis kami.</p>
    </div>

<!-- 3 -->
    <div class="card">
    <h4 class="font-bold text-lg">Michael Tan</h4>
    <p class="text-sm text-gray-500 mb-3">CEO • SaaS Startup</p>
    <div class="text-yellow-400 mb-3">★★★★★</div>
    <p class="text-gray-600">ROI meningkat drastis setelah integrasi sistem digital dari NusaNext.</p>
    </div>

<!-- 7 -->
    <div class="card">
    <h4 class="font-bold text-lg">Hendra Lim</h4>
    <p class="text-sm text-gray-500 mb-3">Owner • Manufacturing Company</p>
    <div class="text-yellow-400 mb-3">★★★★★</div>
    <p class="text-gray-600">Dashboard reporting yang dibuat sangat membantu monitoring produksi secara real-time.</p>
    </div>

<!-- 8 -->
    <div class="card">
    <h4 class="font-bold text-lg">Ayu Pratama</h4>
    <p class="text-sm text-gray-500 mb-3">Marketing Director • Property Group</p>
    <div class="text-yellow-400 mb-3">★★★★★</div>
    <p class="text-gray-600">Lead conversion meningkat signifikan berkat automation funnel yang mereka rancang.</p>
    </div>

<!-- 9 -->
    <div class="card">
    <h4 class="font-bold text-lg">Jonathan Lee</h4>
    <p class="text-sm text-gray-500 mb-3">Founder • Fintech Platform</p>
    <div class="text-yellow-400 mb-3">★★★★★</div>
    <p class="text-gray-600">Security dan performa sistem sangat solid. Kami puas dengan hasilnya.</p>
    </div>

<!-- DUPLIKAT UNTUK LOOP -->
<div class="card">...</div>

</div>
</div>

<!-- ===== ROW 2 (KIRI → KANAN) ===== -->
<div class="overflow-hidden">
<div class="testi-track row-right">

<!-- 4 -->
    <div class="card">
    <h4 class="font-bold text-lg">Dimas Saputra</h4>
    <p class="text-sm text-gray-500 mb-3">Co-Founder • Logistics Startup</p>
    <div class="text-yellow-400 mb-3">★★★★★</div>
    <p class="text-gray-600">Tracking system yang dibangun sangat presisi dan user friendly.</p>
    </div>

<!-- 5 -->
    <div class="card">
    <h4 class="font-bold text-lg">Clara Angeline</h4>
    <p class="text-sm text-gray-500 mb-3">Director • Education Platform</p>
    <div class="text-yellow-400 mb-3">★★★★★</div>
    <p class="text-gray-600">Platform e-learning kami menjadi jauh lebih stabil dan cepat.</p>
    </div>

<!-- 6 -->
    <div class="card">
    <h4 class="font-bold text-lg">Budi Hartono</h4>
    <p class="text-sm text-gray-500 mb-3">Owner • Retail Chain</p>
    <div class="text-yellow-400 mb-3">★★★★★</div>
    <p class="text-gray-600">Integrasi POS dan inventory sangat membantu pertumbuhan cabang kami.</p>
    </div>

<!-- 10 -->
    <div class="card">
    <h4 class="font-bold text-lg">Nadia Putri</h4>
    <p class="text-sm text-gray-500 mb-3">Founder • Beauty Brand</p>
    <div class="text-yellow-400 mb-3">★★★★★</div>
    <p class="text-gray-600">Website kami kini tampil premium dan conversion rate meningkat.</p>
    </div>

<!-- 11 -->
    <div class="card">
    <h4 class="font-bold text-lg">Andre Wijaya</h4>
    <p class="text-sm text-gray-500 mb-3">CEO • IT Consultant</p>
    <div class="text-yellow-400 mb-3">★★★★★</div>
    <p class="text-gray-600">Kolaborasi terbaik yang pernah kami alami dalam pengembangan sistem enterprise.</p>
    </div>

<!-- 12 -->
    <div class="card">
    <h4 class="font-bold text-lg">Lisa Oktaviani</h4>
    <p class="text-sm text-gray-500 mb-3">Founder • Creative Studio</p>
    <div class="text-yellow-400 mb-3">★★★★★</div>
    <p class="text-gray-600">Tim sangat responsif dan hasil akhirnya melebihi ekspektasi kami.</p>
    </div>

<!-- DUPLIKAT UNTUK LOOP -->
<div class="card">...</div>

</div>
</div>

</div>
</section>
<!-- ============================================================
     END TESTIMONIAL PAGE CONTENT
     ============================================================ -->
@endsection
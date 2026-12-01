<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Nexa membantu bisnis membangun produk digital yang lebih cepat, cerdas, dan siap berkembang.">
    <meta name="theme-color" content="#020617">

    <title>Nexa — Build, Launch, Grow</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 6rem;
        }

        body {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .gradient-text {
            background: linear-gradient(90deg, #fb923c 0%, #f43f5e 55%, #e879f9 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-glow {
            background:
                radial-gradient(circle at 18% 20%, rgba(249, 115, 22, .16), transparent 30%),
                radial-gradient(circle at 82% 45%, rgba(217, 70, 239, .12), transparent 28%);
        }

        .float-card {
            animation: float-card 6s ease-in-out infinite;
        }

        @keyframes float-card {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body class="bg-slate-950 text-white antialiased">
    <header class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-slate-950/85 backdrop-blur-xl">
        <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 sm:px-8" aria-label="Navigasi utama">
            <a href="#home" class="flex items-center gap-3" aria-label="Nexa, kembali ke beranda">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-orange-400 to-rose-500 text-lg font-black text-white shadow-lg shadow-orange-500/20">N</span>
                <span class="text-xl font-black tracking-tight">Nexa<span class="text-orange-400">.</span></span>
            </a>

            <div class="hidden items-center gap-8 text-sm font-medium text-slate-300 lg:flex">
                <a href="#solutions" class="transition hover:text-white">Solusi</a>
                <a href="#features" class="transition hover:text-white">Keunggulan</a>
                <a href="#process" class="transition hover:text-white">Cara Kerja</a>
                <a href="#commitment" class="transition hover:text-white">Komitmen</a>
            </div>

            <div class="hidden items-center gap-3 lg:flex">
                <a href="{{ route('home') }}" class="rounded-xl border border-white/15 px-4 py-2.5 text-sm font-semibold text-slate-200 transition hover:border-white/30 hover:bg-white/5">
                    &larr; Back
                </a>
                <a href="{{ route('contact') }}" class="rounded-xl bg-orange-500 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-orange-400">
                    Konsultasi Gratis
                </a>
            </div>

            <button id="menuToggle"
                    type="button"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/15 text-slate-100 lg:hidden"
                    aria-label="Buka navigasi"
                    aria-expanded="false"
                    aria-controls="mobileMenu">
                <svg id="menuIcon" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </nav>

        <div id="mobileMenu" class="hidden border-t border-white/10 bg-slate-950 px-5 py-4 lg:hidden">
            <div class="mx-auto flex max-w-7xl flex-col gap-1">
                <a href="#solutions" class="rounded-lg px-3 py-3 text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white">Solusi</a>
                <a href="#features" class="rounded-lg px-3 py-3 text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white">Keunggulan</a>
                <a href="#process" class="rounded-lg px-3 py-3 text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white">Cara Kerja</a>
                <a href="#commitment" class="rounded-lg px-3 py-3 text-sm font-medium text-slate-300 hover:bg-white/5 hover:text-white">Komitmen</a>
                <div class="mt-2 grid grid-cols-2 gap-3 border-t border-white/10 pt-4">
                    <a href="{{ route('home') }}" class="rounded-xl border border-white/15 px-4 py-3 text-center text-sm font-semibold text-slate-200">
                        &larr; Back
                    </a>
                    <a href="{{ route('contact') }}" class="rounded-xl bg-orange-500 px-4 py-3 text-center text-sm font-bold text-white">
                        Konsultasi
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section id="home" class="hero-glow relative overflow-hidden pt-32 sm:pt-36">
            <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,.025)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,.025)_1px,transparent_1px)] bg-[size:64px_64px] [mask-image:linear-gradient(to_bottom,black,transparent)]" aria-hidden="true"></div>
            <div class="relative mx-auto grid max-w-7xl items-center gap-16 px-5 pb-20 sm:px-8 lg:min-h-[680px] lg:grid-cols-[1.02fr_.98fr] lg:gap-10 lg:pb-24">
                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 rounded-full border border-orange-400/20 bg-orange-400/10 px-4 py-2 text-xs font-bold uppercase tracking-[.16em] text-orange-200">
                        <span class="h-2 w-2 rounded-full bg-orange-400"></span>
                        Partner pertumbuhan digital Anda
                    </div>

                    <h1 class="mt-7 max-w-2xl text-5xl font-black leading-[1.08] tracking-tight sm:text-6xl lg:text-7xl">
                        Ubah ide menjadi
                        <span class="gradient-text">dampak nyata.</span>
                    </h1>

                    <p class="mt-6 max-w-xl text-base leading-8 text-slate-300 sm:text-lg">
                        Bangun pengalaman digital yang lebih baik untuk pelanggan dan bisnis Anda. Nexa menyatukan strategi, desain, dan teknologi dalam satu langkah.
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="#solutions" class="inline-flex items-center justify-center gap-2 rounded-xl bg-orange-500 px-6 py-3.5 font-bold text-white shadow-lg shadow-orange-500/20 transition hover:-translate-y-0.5 hover:bg-orange-400">
                            Jelajahi solusi
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center rounded-xl border border-white/15 px-6 py-3.5 font-bold text-white transition hover:border-white/30 hover:bg-white/5">
                            Diskusikan project
                        </a>
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-3 border-t border-white/10 pt-7">
                        <div>
                            <p class="text-sm font-black text-orange-400">01</p>
                            <p class="mt-1 text-sm font-bold text-white">Strategi</p>
                            <p class="mt-1 text-xs leading-5 text-slate-400">Mulai dari tujuan bisnis</p>
                        </div>
                        <div>
                            <p class="text-sm font-black text-orange-400">02</p>
                            <p class="mt-1 text-sm font-bold text-white">Pengalaman</p>
                            <p class="mt-1 text-xs leading-5 text-slate-400">Fokus pada pengguna</p>
                        </div>
                        <div>
                            <p class="text-sm font-black text-orange-400">03</p>
                            <p class="mt-1 text-sm font-bold text-white">Teknologi</p>
                            <p class="mt-1 text-xs leading-5 text-slate-400">Siap untuk berkembang</p>
                        </div>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-xl lg:ml-auto">
                    <div class="absolute -inset-6 rounded-[2.5rem] bg-gradient-to-br from-orange-500/20 via-rose-500/10 to-fuchsia-500/20 blur-2xl" aria-hidden="true"></div>
                    <div class="float-card relative rounded-[2rem] border border-white/10 bg-white/[.07] p-3 shadow-[0_30px_90px_rgba(0,0,0,.35)] backdrop-blur-xl sm:p-5">
                        <div class="rounded-[1.5rem] bg-white p-5 text-slate-900 sm:p-7">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pratinjau dashboard · Data simulasi</p>
                                    <h2 class="mt-1 text-lg font-black">Performa bisnis</h2>
                                </div>
                                <span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-500">30 hari</span>
                            </div>

                            <div class="mt-7 flex items-end justify-between gap-4">
                                <div>
                                    <p class="text-sm text-slate-500">Pendapatan</p>
                                    <p class="mt-1 text-3xl font-black tracking-tight sm:text-4xl">Rp 284,6 jt</p>
                                </div>
                                <span class="mb-1 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-600">+18,4%</span>
                            </div>

                            <div class="mt-6 rounded-2xl bg-slate-50 p-3 sm:p-4">
                                <div class="flex items-center justify-between text-xs text-slate-400">
                                    <span>Pertumbuhan bulanan</span>
                                    <span>Jan – Jun</span>
                                </div>
                                <svg viewBox="0 0 520 170" class="mt-3 h-36 w-full" role="img" aria-label="Grafik pertumbuhan bisnis meningkat">
                                    <defs>
                                        <linearGradient id="chartFill" x1="0" x2="0" y1="0" y2="1">
                                            <stop offset="0%" stop-color="#f97316" stop-opacity=".24"/>
                                            <stop offset="100%" stop-color="#f97316" stop-opacity="0"/>
                                        </linearGradient>
                                    </defs>
                                    <path d="M0 145 C45 130 55 120 90 126 S145 113 175 100 S225 105 260 79 S315 83 350 59 S410 70 440 38 S490 27 520 10 V170 H0 Z" fill="url(#chartFill)"/>
                                    <path d="M0 145 C45 130 55 120 90 126 S145 113 175 100 S225 105 260 79 S315 83 350 59 S410 70 440 38 S490 27 520 10" fill="none" stroke="#f97316" stroke-linecap="round" stroke-width="5"/>
                                    <circle cx="440" cy="38" r="6" fill="#fff" stroke="#f97316" stroke-width="4"/>
                                </svg>
                                <div class="flex justify-between px-1 text-[10px] font-medium text-slate-400">
                                    <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>Mei</span><span>Jun</span>
                                </div>
                            </div>

                            <div class="mt-4 grid grid-cols-2 gap-3">
                                <div class="rounded-xl border border-slate-100 p-3">
                                    <p class="text-xs text-slate-500">Pelanggan baru</p>
                                    <p class="mt-1 text-xl font-black">2.840</p>
                                    <p class="mt-1 text-[11px] font-semibold text-emerald-600">+12,8% bulan ini</p>
                                </div>
                                <div class="rounded-xl border border-slate-100 p-3">
                                    <p class="text-xs text-slate-500">Conversion rate</p>
                                    <p class="mt-1 text-xl font-black">8,6%</p>
                                    <p class="mt-1 text-[11px] font-semibold text-emerald-600">+2,1% bulan ini</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-5 -left-3 hidden rounded-2xl border border-white/10 bg-slate-900/90 p-4 shadow-xl backdrop-blur sm:block sm:-left-8">
                        <p class="text-xs text-slate-400">Roadmap project</p>
                        <p class="mt-1 text-lg font-black">Langkah terukur <span class="text-emerald-400">↗</span></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="border-y border-white/5 bg-slate-900/50 py-8" aria-label="Kapabilitas tim">
            <div class="mx-auto flex max-w-7xl flex-col items-center gap-6 px-5 sm:px-8 md:flex-row md:justify-between">
                <p class="text-center text-xs font-bold uppercase tracking-[.18em] text-slate-500 md:text-left">
                    Kapabilitas digital dalam satu alur
                </p>
                <div class="flex flex-wrap items-center justify-center gap-x-9 gap-y-3 text-sm font-black tracking-wide text-slate-400 sm:gap-x-12">
                    <span>PRODUCT STRATEGY</span>
                    <span>UI/UX DESIGN</span>
                    <span>WEB DEVELOPMENT</span>
                    <span>DIGITAL GROWTH</span>
                </div>
            </div>
        </section>

        <section id="features" class="bg-white py-24 text-slate-900 sm:py-28">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-black uppercase tracking-[.2em] text-orange-600">Yang kami hadirkan</p>
                    <h2 class="mt-4 text-3xl font-black tracking-tight sm:text-5xl">
                        Semua yang dibutuhkan untuk <span class="text-orange-600">bertumbuh.</span>
                    </h2>
                    <p class="mt-5 text-base leading-7 text-slate-600">
                        Dari validasi ide sampai produk siap digunakan, setiap keputusan dibuat untuk memberi nilai nyata bagi bisnis Anda.
                    </p>
                </div>

                <div class="mt-14 grid gap-5 md:grid-cols-3">
                    <article class="rounded-3xl border border-slate-200 bg-slate-50 p-7 transition hover:-translate-y-1 hover:border-orange-200 hover:shadow-xl hover:shadow-orange-950/5">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-100 text-orange-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3 4 7v5c0 5 3.4 8 8 9 4.6-1 8-4 8-9V7l-8-4Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m9 12 2 2 4-4"/></svg>
                        </div>
                        <h3 class="mt-6 text-xl font-black">Strategi yang terarah</h3>
                        <p class="mt-3 leading-7 text-slate-600">Kami mulai dari memahami tantangan, pengguna, dan tujuan bisnis agar solusi yang dibangun tepat sasaran.</p>
                    </article>
                    <article class="rounded-3xl border border-slate-200 bg-slate-50 p-7 transition hover:-translate-y-1 hover:border-rose-200 hover:shadow-xl hover:shadow-rose-950/5">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-100 text-rose-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15l3-4 3 2 5-7"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 6h3v3"/></svg>
                        </div>
                        <h3 class="mt-6 text-xl font-black">Desain berorientasi hasil</h3>
                        <p class="mt-3 leading-7 text-slate-600">Antarmuka yang intuitif dan konsisten membantu pengguna menyelesaikan kebutuhan dengan lebih mudah.</p>
                    </article>
                    <article class="rounded-3xl border border-slate-200 bg-slate-50 p-7 transition hover:-translate-y-1 hover:border-fuchsia-200 hover:shadow-xl hover:shadow-fuchsia-950/5">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-fuchsia-100 text-fuchsia-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v3m0 12v3M3 12h3m12 0h3M5.64 5.64l2.12 2.12m8.48 8.48 2.12 2.12m0-12.72-2.12 2.12m-8.48 8.48-2.12 2.12"/><circle cx="12" cy="12" r="4" stroke-width="1.8"/></svg>
                        </div>
                        <h3 class="mt-6 text-xl font-black">Teknologi siap berkembang</h3>
                        <p class="mt-3 leading-7 text-slate-600">Fondasi yang cepat, aman, dan fleksibel menjaga produk tetap siap mengikuti pertumbuhan bisnis.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="solutions" class="overflow-hidden bg-slate-900 py-24 sm:py-28">
            <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 sm:px-8 lg:grid-cols-2">
                <div>
                    <p class="text-xs font-black uppercase tracking-[.2em] text-orange-400">Satu partner, banyak kemungkinan</p>
                    <h2 class="mt-4 text-3xl font-black leading-tight tracking-tight sm:text-5xl">
                        Solusi digital yang bekerja untuk bisnis Anda.
                    </h2>
                    <p class="mt-5 max-w-xl leading-8 text-slate-300">
                        Kami menggabungkan pemikiran strategis dan eksekusi teknis untuk membuat pengalaman digital yang relevan hari ini dan tetap siap untuk esok.
                    </p>

                    <div class="mt-8 space-y-5">
                        <div class="flex gap-4">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-orange-500/15 text-sm font-black text-orange-400">✓</span>
                            <div>
                                <h3 class="font-bold">Website dan platform digital</h3>
                                <p class="mt-1 text-sm leading-6 text-slate-400">Bangun kehadiran digital yang cepat, mudah digunakan, dan mudah ditemukan.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-orange-500/15 text-sm font-black text-orange-400">✓</span>
                            <div>
                                <h3 class="font-bold">Produk dan aplikasi bisnis</h3>
                                <p class="mt-1 text-sm leading-6 text-slate-400">Sederhanakan proses kerja dengan aplikasi yang dirancang sesuai kebutuhan tim Anda.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-orange-500/15 text-sm font-black text-orange-400">✓</span>
                            <div>
                                <h3 class="font-bold">Brand dan pengalaman pengguna</h3>
                                <p class="mt-1 text-sm leading-6 text-slate-400">Bangun identitas dan pengalaman yang konsisten di setiap titik interaksi.</p>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('contact') }}" class="mt-9 inline-flex items-center gap-2 font-bold text-orange-400 transition hover:text-orange-300">
                        Temukan solusi yang tepat <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="relative">
                    <div class="absolute -inset-10 rounded-full bg-orange-500/10 blur-3xl" aria-hidden="true"></div>
                    <div class="relative rounded-[2rem] border border-white/10 bg-slate-950 p-5 shadow-2xl sm:p-7">
                        <div class="flex items-center justify-between border-b border-white/10 pb-5">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500/15 text-orange-400">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15l3-4 3 2 5-7"/></svg>
                                </span>
                                <div>
                                    <p class="font-bold">Business insights</p>
                                    <p class="text-xs text-slate-500">Ringkasan performa</p>
                                </div>
                            </div>
                            <span class="rounded-full bg-emerald-400/10 px-3 py-1 text-xs font-bold text-emerald-400">Live</span>
                        </div>

                        <div class="mt-6 grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-white/[.04] p-4">
                                <p class="text-xs text-slate-400">Pengunjung</p>
                                <p class="mt-2 text-2xl font-black">24.8k</p>
                                <p class="mt-1 text-xs font-semibold text-emerald-400">+16,2%</p>
                            </div>
                            <div class="rounded-2xl bg-white/[.04] p-4">
                                <p class="text-xs text-slate-400">Engagement</p>
                                <p class="mt-2 text-2xl font-black">7m 42s</p>
                                <p class="mt-1 text-xs font-semibold text-emerald-400">+8,7%</p>
                            </div>
                        </div>

                        <div class="mt-4 rounded-2xl bg-white/[.04] p-4 sm:p-5">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-bold">Aktivitas pengguna</p>
                                <span class="text-xs text-slate-500">Minggu ini</span>
                            </div>
                            <div class="mt-6 flex h-36 items-end gap-2 sm:gap-3" aria-label="Grafik aktivitas pengguna">
                                <span class="h-[34%] flex-1 rounded-t-md bg-orange-500/50"></span>
                                <span class="h-[52%] flex-1 rounded-t-md bg-orange-500/60"></span>
                                <span class="h-[43%] flex-1 rounded-t-md bg-orange-500/70"></span>
                                <span class="h-[72%] flex-1 rounded-t-md bg-orange-500/80"></span>
                                <span class="h-[61%] flex-1 rounded-t-md bg-orange-500/75"></span>
                                <span class="h-[88%] flex-1 rounded-t-md bg-orange-400"></span>
                                <span class="h-[100%] flex-1 rounded-t-md bg-gradient-to-t from-orange-500 to-rose-400"></span>
                            </div>
                            <div class="mt-3 flex justify-between text-[10px] text-slate-500">
                                <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between rounded-2xl border border-white/10 px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-fuchsia-500/15 text-sm font-bold text-fuchsia-300">N</span>
                                <div>
                                    <p class="text-sm font-bold">Pengalaman pelanggan</p>
                                    <p class="text-xs text-slate-500">Skor kepuasan</p>
                                </div>
                            </div>
                            <span class="text-lg font-black text-white">4.9<span class="text-xs text-slate-500">/5</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="process" class="bg-slate-50 py-24 text-slate-900 sm:py-28">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-black uppercase tracking-[.2em] text-orange-600">Cara kerja kami</p>
                    <h2 class="mt-4 text-3xl font-black tracking-tight sm:text-5xl">Dari ide ke hasil, lebih terarah.</h2>
                    <p class="mt-5 leading-7 text-slate-600">Kolaborasi yang transparan menjaga setiap tahap tetap fokus pada tujuan bisnis Anda.</p>
                </div>

                <div class="mt-14 grid gap-8 md:grid-cols-3">
                    <article class="relative rounded-3xl bg-white p-7 shadow-sm">
                        <span class="text-sm font-black tracking-widest text-orange-600">01 / DISCOVER</span>
                        <h3 class="mt-5 text-xl font-black">Pahami peluang</h3>
                        <p class="mt-3 leading-7 text-slate-600">Kami menggali tujuan, pengguna, dan tantangan untuk menentukan arah solusi yang paling bernilai.</p>
                    </article>
                    <article class="relative rounded-3xl bg-white p-7 shadow-sm">
                        <span class="text-sm font-black tracking-widest text-orange-600">02 / DESIGN</span>
                        <h3 class="mt-5 text-xl font-black">Rancang pengalaman</h3>
                        <p class="mt-3 leading-7 text-slate-600">Ide diterjemahkan menjadi alur dan desain yang jelas, mudah diuji, serta nyaman digunakan.</p>
                    </article>
                    <article class="relative rounded-3xl bg-white p-7 shadow-sm">
                        <span class="text-sm font-black tracking-widest text-orange-600">03 / DELIVER</span>
                        <h3 class="mt-5 text-xl font-black">Bangun dan berkembang</h3>
                        <p class="mt-3 leading-7 text-slate-600">Kami meluncurkan produk dengan kualitas terjaga, lalu membantu menyempurnakannya dari masukan nyata.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="commitment" class="bg-white py-24 text-slate-900 sm:py-28">
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-black uppercase tracking-[.2em] text-orange-600">Komitmen Nexa</p>
                    <h2 class="mt-4 text-3xl font-black tracking-tight sm:text-5xl">Kolaborasi yang jelas sejak hari pertama.</h2>
                    <p class="mt-5 leading-7 text-slate-600">Anda selalu memahami apa yang sedang dikerjakan, alasan di baliknya, dan langkah berikutnya.</p>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-3">
                    <article class="rounded-3xl border border-slate-200 bg-slate-50 p-7">
                        <span class="text-sm font-black text-orange-600">01</span>
                        <h3 class="mt-4 text-xl font-black">Proses transparan</h3>
                        <p class="mt-3 leading-7 text-slate-600">Ruang lingkup, prioritas, dan progres dibicarakan bersama di setiap tahap.</p>
                    </article>
                    <article class="rounded-3xl border border-slate-200 bg-slate-50 p-7">
                        <span class="text-sm font-black text-orange-600">02</span>
                        <h3 class="mt-4 text-xl font-black">Keputusan terarah</h3>
                        <p class="mt-3 leading-7 text-slate-600">Setiap pilihan desain dan teknologi dikaitkan dengan kebutuhan pengguna dan bisnis.</p>
                    </article>
                    <article class="rounded-3xl border border-slate-200 bg-slate-50 p-7">
                        <span class="text-sm font-black text-orange-600">03</span>
                        <h3 class="mt-4 text-xl font-black">Dukungan berkelanjutan</h3>
                        <p class="mt-3 leading-7 text-slate-600">Peluncuran menjadi awal untuk belajar, menyempurnakan, dan mengembangkan produk.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="contact" class="relative overflow-hidden bg-gradient-to-br from-orange-500 via-rose-500 to-pink-600 py-20 sm:py-24">
            <div class="absolute -right-20 -top-32 h-96 w-96 rounded-full border-[60px] border-white/10" aria-hidden="true"></div>
            <div class="relative mx-auto flex max-w-7xl flex-col gap-8 px-5 sm:px-8 md:flex-row md:items-center md:justify-between">
                <div class="max-w-2xl">
                    <p class="text-xs font-black uppercase tracking-[.2em] text-white/75">Siap memulai?</p>
                    <h2 class="mt-4 text-3xl font-black leading-tight tracking-tight sm:text-5xl">Mari bangun sesuatu yang berarti.</h2>
                    <p class="mt-4 max-w-xl leading-7 text-white/85">Ceritakan tantangan Anda. Kami siap membantu menemukan langkah digital berikutnya.</p>
                </div>
                <a href="{{ route('contact') }}" class="inline-flex shrink-0 items-center justify-center gap-3 rounded-xl bg-slate-950 px-6 py-4 font-bold text-white shadow-xl transition hover:-translate-y-0.5 hover:bg-slate-900">
                    Mulai konsultasi <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </section>
    </main>

    <footer class="bg-slate-950">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-12 sm:px-8 md:grid-cols-[1.3fr_.7fr_.7fr]">
            <div>
                <a href="#home" class="inline-flex items-center gap-3" aria-label="Nexa, kembali ke atas">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-orange-400 to-rose-500 font-black text-white">N</span>
                    <span class="text-lg font-black">Nexa<span class="text-orange-400">.</span></span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-6 text-slate-400">
                    Partner digital untuk membantu ide dan bisnis bertumbuh melalui strategi, desain, dan teknologi.
                </p>
            </div>

            <div>
                <h2 class="text-sm font-bold text-white">Jelajahi</h2>
                <div class="mt-4 flex flex-col gap-3 text-sm text-slate-400">
                    <a href="#solutions" class="transition hover:text-white">Solusi</a>
                    <a href="#features" class="transition hover:text-white">Keunggulan</a>
                    <a href="#process" class="transition hover:text-white">Cara Kerja</a>
                </div>
            </div>

            <div>
                <h2 class="text-sm font-bold text-white">Hubungi kami</h2>
                <div class="mt-4 flex flex-col gap-3 text-sm text-slate-400">
                    <a href="{{ route('contact') }}" class="transition hover:text-white">Konsultasi project</a>
                    <a href="{{ route('home') }}" class="transition hover:text-white">&larr; Back to Home</a>
                </div>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-5 text-xs text-slate-500 sm:px-8 md:flex-row md:items-center md:justify-between">
                <p>&copy; {{ date('Y') }} Nexa. Seluruh hak cipta dilindungi.</p>
                <p>Dibuat untuk masa depan bisnis digital.</p>
            </div>
        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        function closeMobileMenu() {
            mobileMenu.classList.add('hidden');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.setAttribute('aria-label', 'Buka navigasi');
        }

        menuToggle.addEventListener('click', () => {
            const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!isOpen));
            menuToggle.setAttribute('aria-label', isOpen ? 'Buka navigasi' : 'Tutup navigasi');
            mobileMenu.classList.toggle('hidden', isOpen);
        });

        mobileMenu.querySelectorAll('a[href^="#"]').forEach((link) => {
            link.addEventListener('click', closeMobileMenu);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeMobileMenu();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                closeMobileMenu();
            }
        });
    </script>
</body>
</html>

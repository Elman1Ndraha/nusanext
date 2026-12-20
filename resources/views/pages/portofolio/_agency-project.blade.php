<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $project['title'] }} — {{ $project['category'] }} project showcase by Nusanext.">
    <meta name="theme-color" content="#111210">
    <title>{{ $project['title'] }} — Nusanext Selected Work</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Manrope', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif']
                    },
                    colors: {
                        ink: '#111210',
                        paper: '#F5F5F0',
                        lime: '#C8F169'
                    }
                }
            }
        };
    </script>
    <style>
        html { scroll-behavior: smooth; }
        body { background: #111210; color: #F5F5F0; font-family: Manrope, sans-serif; }
        ::selection { background: #C8F169; color: #111210; }
        .noise { background-image: radial-gradient(rgba(255,255,255,.08) 1px, transparent 1px); background-size: 18px 18px; }
        .reveal { opacity: 0; transform: translateY(28px); transition: opacity .8s ease, transform .8s cubic-bezier(.2,.7,.2,1); }
        .reveal.is-visible { opacity: 1; transform: none; }
        .project-image { transition: transform .9s cubic-bezier(.2,.7,.2,1), filter .4s ease; }
        .project-frame:hover .project-image { transform: scale(1.035); }
        .marquee-track { animation: marquee 24s linear infinite; }
        @keyframes marquee { to { transform: translateX(-50%); } }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .reveal { opacity: 1; transform: none; transition: none; }
            .marquee-track { animation: none; }
        }
    </style>
</head>
<body class="overflow-x-hidden">
    @php
        $imageUrl = asset('images/' . rawurlencode(basename($project['image'])));
        $phone = preg_replace('/\D+/', '', \App\Services\PageContentManager::get('home', 'whatsapp_number', '+62895321348641'));
        $consultMessage = 'Halo Nusanext, saya tertarik dengan proyek serupa: ' . $project['title'] . '.';
        $works = [
            ['porto-1', '01', 'Business Management Dashboard'],
            ['porto-2', '02', 'Online Store'],
            ['porto-3', '03', 'Startup Landing Page'],
            ['porto-4', '04', 'Bookly'],
            ['porto-5', '05', 'FinTrack'],
        ];
    @endphp

    <header class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-ink/85 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-[1440px] items-center justify-between px-5 py-4 md:px-10" aria-label="Navigasi utama">
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="font-display text-lg font-extrabold tracking-tight">NUSANEXT<span class="text-lime">.</span></a>
                <a href="{{ route('home') }}" class="hidden text-xs font-bold text-white/55 hover:text-lime sm:inline-flex">← Back</a>
            </div>
            <div class="hidden items-center gap-8 text-sm text-white/65 md:flex">
                <a href="{{ route('home') }}" class="hover:text-lime">Home</a>
                <a href="#projects" class="hover:text-lime">Projects</a>
                <a href="#services" class="hover:text-lime">Services</a>
                <a href="#about" class="hover:text-lime">About</a>
                <a href="#contact" class="hover:text-lime">Contact</a>
            </div>
            <a href="#contact" class="hidden rounded-full bg-lime px-5 py-2.5 text-sm font-extrabold text-ink md:inline-flex">Let&rsquo;s Talk ↗</a>
            <button id="menuButton" type="button" aria-expanded="false" aria-controls="mobileMenu" class="grid h-10 w-10 place-items-center rounded-full border border-white/20 md:hidden">
                <span class="sr-only">Buka menu</span><span aria-hidden="true">☰</span>
            </button>
        </nav>
        <div id="mobileMenu" class="hidden border-t border-white/10 px-5 py-5 md:hidden">
            <div class="grid gap-4 text-sm">
                <a href="{{ route('home') }}">Home</a><a href="#projects">Projects</a><a href="#services">Services</a><a href="#about">About</a><a href="#contact">Contact</a>
            </div>
        </div>
    </header>

    <main>
        <section class="relative flex min-h-[760px] items-end overflow-hidden pt-28">
            <div class="noise pointer-events-none absolute inset-0 opacity-30"></div>
            <div class="pointer-events-none absolute -right-24 top-20 h-[420px] w-[420px] rounded-full border border-lime/25"></div>
            <div class="pointer-events-none absolute right-16 top-48 h-52 w-52 rotate-12 rounded-[4rem] bg-lime/10 blur-sm"></div>
            <div class="mx-auto w-full max-w-[1440px] px-5 pb-16 md:px-10 md:pb-24">
                <div class="reveal max-w-5xl">
                    <p class="mb-7 text-xs font-bold uppercase tracking-[.28em] text-lime">Digital Experience &amp; Web Development</p>
                    <h1 class="font-display text-[clamp(3.4rem,8.2vw,8.5rem)] font-extrabold leading-[.86] tracking-[-.075em]">Building Digital<br>Experiences That <span class="text-lime">Matter.</span></h1>
                    <div class="mt-10 grid gap-8 md:grid-cols-[1fr_auto] md:items-end">
                        <p class="max-w-2xl text-lg leading-8 text-white/62">Mengubah ide menjadi pengalaman digital melalui desain kreatif, teknologi modern, dan solusi website yang dirancang untuk memberikan dampak nyata.</p>
                        <div class="flex flex-wrap gap-3">
                            <a href="#projects" class="rounded-full bg-lime px-6 py-3.5 text-sm font-extrabold text-ink">Explore My Work ↓</a>
                            <a href="#contact" class="rounded-full border border-white/25 px-6 py-3.5 text-sm font-bold">Let&rsquo;s Collaborate ↗</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="overflow-hidden border-y border-white/10 py-4">
            <div class="marquee-track flex w-max gap-10 whitespace-nowrap text-xs font-bold uppercase tracking-[.22em] text-white/45">
                @for($i = 0; $i < 2; $i++)
                    <span>Strategy</span><span class="text-lime">✦</span><span>Design</span><span class="text-lime">✦</span><span>Development</span><span class="text-lime">✦</span><span>Digital Impact</span><span class="text-lime">✦</span>
                @endfor
            </div>
        </div>

        <section id="projects" class="mx-auto max-w-[1440px] px-5 py-24 md:px-10 md:py-32">
            <div class="reveal mb-14 grid gap-6 md:grid-cols-[1fr_.65fr]">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[.24em] text-lime">Selected Works</p>
                    <h2 class="mt-5 font-display text-5xl font-extrabold tracking-[-.06em] md:text-7xl">Projects<span class="text-lime">.</span></h2>
                </div>
                <p class="max-w-xl self-end text-base leading-7 text-white/55">Beberapa solusi digital yang dirancang untuk membantu bisnis berkembang melalui teknologi dan pengalaman pengguna yang lebih baik.</p>
            </div>

            <article id="project-preview" class="reveal project-frame overflow-hidden border-t border-white/20 pt-6">
                <div class="grid gap-7 lg:grid-cols-[.32fr_1fr]">
                    <div class="flex flex-col justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[.22em] text-lime">Project {{ $project['number'] }} — {{ $project['category'] }}</p>
                            <h3 class="mt-5 font-display text-4xl font-extrabold leading-tight tracking-[-.055em] md:text-6xl">{{ $project['title'] }}</h3>
                            <p class="mt-6 max-w-md leading-7 text-white/58">{{ $project['description'] }}</p>
                        </div>
                        <div class="mt-10 flex flex-wrap gap-3">
                            <a href="#preview" class="rounded-full bg-lime px-5 py-3 text-sm font-extrabold text-ink">Live Show — Lihat Demo ↗</a>
                            <a href="https://wa.me/{{ $phone }}?text={{ rawurlencode($consultMessage) }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-white/25 px-5 py-3 text-sm font-bold">Konsultasi Proyek Serupa</a>
                        </div>
                    </div>
                    <div id="preview" class="relative overflow-hidden rounded-[1.5rem] bg-[#242520] p-3 md:p-5">
                        <div class="mb-3 flex items-center gap-2 px-1"><span class="h-2 w-2 rounded-full bg-lime"></span><span class="h-2 w-2 rounded-full bg-white/25"></span><span class="h-2 w-2 rounded-full bg-white/25"></span></div>
                        <div class="aspect-[16/10] overflow-hidden rounded-xl bg-white">
                            <img src="{{ $imageUrl }}" alt="Preview {{ $project['title'] }} — {{ $project['category'] }}" class="project-image h-full w-full object-cover object-top" loading="lazy">
                        </div>
                    </div>
                </div>
                <div class="mt-8 grid gap-px overflow-hidden rounded-2xl bg-white/10 md:grid-cols-4">
                    @foreach($project['features'] as $feature)
                        <div class="bg-ink px-5 py-5 text-sm text-white/65"><span class="mr-2 text-lime">↗</span>{{ $feature }}</div>
                    @endforeach
                </div>
            </article>

            <div class="mt-24 grid gap-px border-y border-white/15 bg-white/15 md:grid-cols-5">
                @foreach($works as [$slug, $number, $name])
                    <a href="{{ url('/portfolio/' . $slug) }}" class="{{ $slug === $project['slug'] ? 'bg-lime text-ink' : 'bg-ink text-white/65 hover:bg-white/5' }} p-5 transition">
                        <span class="text-xs font-bold">{{ $number }}</span>
                        <span class="mt-8 block font-display text-sm font-bold">{{ $name }}</span>
                    </a>
                @endforeach
            </div>
        </section>

        <section id="services" class="border-y border-white/10 bg-paper py-24 text-ink md:py-32">
            <div class="mx-auto max-w-[1440px] px-5 md:px-10">
                <div class="reveal">
                    <p class="text-xs font-bold uppercase tracking-[.24em] text-ink/45">Services</p>
                    <h2 class="mt-5 max-w-4xl font-display text-5xl font-extrabold leading-[.95] tracking-[-.06em] md:text-7xl">What I Can Build For You.</h2>
                </div>
                <div class="mt-14 border-t border-ink/20">
                    @foreach(['Custom Website Development','E-Commerce Development','Dashboard & Admin Panel','Business Management System','Booking & Reservation System','UI/UX Design'] as $index => $service)
                        <div class="reveal group grid items-center gap-4 border-b border-ink/20 py-6 md:grid-cols-[70px_1fr_auto]">
                            <span class="text-xs font-bold text-ink/40">0{{ $index + 1 }}</span>
                            <h3 class="font-display text-2xl font-bold tracking-tight md:text-4xl">{{ $service }}</h3>
                            <span class="text-3xl transition-transform group-hover:translate-x-2 group-hover:-translate-y-1">↗</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="about" class="mx-auto max-w-[1440px] px-5 py-24 md:px-10 md:py-32">
            <div class="reveal grid gap-12 md:grid-cols-[.7fr_1fr]">
                <p class="text-xs font-bold uppercase tracking-[.24em] text-lime">Why Work With Me</p>
                <div>
                    <h2 class="font-display text-5xl font-extrabold leading-[.92] tracking-[-.065em] md:text-8xl">More Than Just a Website.</h2>
                    <div class="mt-12 grid gap-px bg-white/15 sm:grid-cols-2">
                        @foreach(['Modern & Responsive Design','User-Centered Experience','Scalable Architecture','Clean Development','Business-Oriented Solutions'] as $advantage)
                            <div class="bg-ink p-6 text-sm font-semibold text-white/70">{{ $advantage }}</div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section id="contact" class="mx-5 mb-5 overflow-hidden rounded-[2rem] bg-lime px-5 py-20 text-ink md:mx-10 md:px-12 md:py-28">
            <div class="reveal mx-auto max-w-[1280px]">
                <p class="text-xs font-bold uppercase tracking-[.24em]">Start a Project</p>
                <h2 class="mt-6 max-w-5xl font-display text-5xl font-extrabold leading-[.92] tracking-[-.065em] md:text-8xl">Have an Idea? Let&rsquo;s Make It Happen.</h2>
                <p class="mt-8 max-w-2xl leading-7 text-ink/65">Setiap bisnis memiliki kebutuhan digital yang berbeda. Mari diskusikan ide dan wujudkan solusi website yang tepat untuk bisnis Anda.</p>
                <div class="mt-10 flex flex-wrap gap-3">
                    <a href="https://wa.me/{{ $phone }}?text={{ rawurlencode('Halo Nusanext, saya ingin memulai project website.') }}" target="_blank" rel="noopener noreferrer" class="rounded-full bg-ink px-6 py-3.5 text-sm font-extrabold text-white">Start a Project ↗</a>
                    <a href="https://wa.me/{{ $phone }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-ink/30 px-6 py-3.5 text-sm font-extrabold">WhatsApp</a>
                    <a href="mailto:nusanext@gmail.com" class="rounded-full border border-ink/30 px-6 py-3.5 text-sm font-extrabold">nusanext@gmail.com</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="mx-auto max-w-[1440px] px-5 py-10 md:px-10">
        <div class="grid gap-8 border-t border-white/15 pt-8 md:grid-cols-3 md:items-end">
            <a href="{{ route('home') }}" class="font-display text-xl font-extrabold">NUSANEXT<span class="text-lime">.</span></a>
            <p class="text-sm text-white/45 md:text-center">Designed &amp; Developed with Purpose.</p>
            <p class="text-sm text-white/45 md:text-right">© {{ date('Y') }} Nusanext</p>
        </div>
    </footer>

    <script>
        const menuButton = document.getElementById('menuButton');
        const mobileMenu = document.getElementById('mobileMenu');
        menuButton?.addEventListener('click', () => {
            const open = menuButton.getAttribute('aria-expanded') === 'true';
            menuButton.setAttribute('aria-expanded', String(!open));
            mobileMenu.classList.toggle('hidden');
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: .12 });
        document.querySelectorAll('.reveal').forEach((element) => observer.observe(element));
    </script>
</body>
</html>

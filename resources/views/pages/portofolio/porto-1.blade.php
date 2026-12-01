<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Management - Portfolio</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        .glass {
            background: rgba(255,255,255,.08);
            backdrop-filter: blur(15px);
        }

        .card-hover {
            transition: .3s ease;
        }

        .card-hover:hover {
            transform: translateY(-6px);
        }
    </style>
</head>

<body class="bg-slate-950 text-white">

<nav class="fixed top-0 z-50 w-full border-b border-white/10 bg-slate-950/80 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
        <div class="text-xl font-bold">
            Admin<span class="text-indigo-400">Panel</span>
        </div>

        <a href="{{ route('home') }}"
           class="rounded-lg border border-white/20 px-3 py-2 text-sm font-semibold text-white hover:bg-white/10">
            &larr; Back
        </a>

        <button id="menuButton"
                class="rounded-lg bg-white/10 px-4 py-2 md:hidden">
            Menu
        </button>

        <div id="navMenu" class="hidden gap-6 text-sm text-slate-300 md:flex">
            <a href="#dashboard" class="hover:text-white">Dashboard</a>
            <a href="#features" class="hover:text-white">Features</a>
            <a href="#stats" class="hover:text-white">Statistics</a>
        </div>
    </div>
</nav>


<section id="dashboard"
         class="relative flex min-h-screen items-center overflow-hidden pt-20">

    <div class="absolute left-0 top-0 h-96 w-96 rounded-full bg-indigo-600/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-6 lg:grid-cols-2">

        <div>
            <span class="rounded-full bg-indigo-500/10 px-4 py-2 text-sm text-indigo-300">
                Web Application
            </span>

            <h1 class="mt-6 text-5xl font-black leading-tight">
                Modern Dashboard
                <span class="text-indigo-400">
                    Management
                </span>
            </h1>

            <p class="mt-6 max-w-xl leading-8 text-slate-400">
                Dashboard untuk mengelola pengguna, transaksi,
                statistik, aktivitas, dan berbagai data bisnis.
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <button onclick="showNotification()"
                        class="rounded-xl bg-indigo-600 px-6 py-3 font-semibold transition hover:bg-indigo-500">
                    Try Interaction
                </button>

                <a href="#features"
                   class="rounded-xl border border-white/10 px-6 py-3 font-semibold hover:bg-white/5">
                    Explore
                </a>
            </div>
        </div>


        <div class="glass rounded-3xl border border-white/10 p-6 shadow-2xl">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-400">Total Revenue</p>
                    <h2 class="mt-2 text-3xl font-bold">
                        Rp 128.450.000
                    </h2>
                </div>

                <div class="rounded-xl bg-green-500/10 px-3 py-2 text-green-400">
                    +24.5%
                </div>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-4">

                <div class="card-hover rounded-2xl bg-white/5 p-5">
                    <p class="text-sm text-slate-400">Users</p>
                    <p class="mt-2 text-2xl font-bold">2,840</p>
                </div>

                <div class="card-hover rounded-2xl bg-white/5 p-5">
                    <p class="text-sm text-slate-400">Orders</p>
                    <p class="mt-2 text-2xl font-bold">1,294</p>
                </div>

            </div>

            <div class="mt-4 rounded-2xl bg-white/5 p-5">
                <p class="text-sm text-slate-400">
                    Monthly Performance
                </p>

                <div class="mt-5 flex h-32 items-end gap-2">

                    @foreach([30,45,55,40,70,60,85,75,95,80] as $height)
                        <div
                            class="flex-1 rounded-t-lg bg-indigo-500"
                            style="height: {{ $height }}%"
                        ></div>
                    @endforeach

                </div>
            </div>

        </div>

    </div>
</section>


<section id="features" class="bg-white py-24 text-slate-900">

    <div class="mx-auto max-w-7xl px-6">

        <div class="text-center">
            <p class="font-semibold text-indigo-600">
                FEATURES
            </p>

            <h2 class="mt-3 text-4xl font-bold">
                Everything You Need
            </h2>
        </div>

        <div class="mt-14 grid gap-6 md:grid-cols-3">

            @foreach([
                ['📊','Analytics','Pantau performa bisnis secara real-time.'],
                ['👥','User Management','Kelola pengguna dan permission.'],
                ['🔔','Notification','Sistem notifikasi aktivitas terbaru.']
            ] as $feature)

                <div class="rounded-2xl border border-slate-200 p-7 transition hover:-translate-y-2 hover:shadow-xl">

                    <div class="text-4xl">
                        {{ $feature[0] }}
                    </div>

                    <h3 class="mt-5 text-xl font-bold">
                        {{ $feature[1] }}
                    </h3>

                    <p class="mt-3 text-slate-600">
                        {{ $feature[2] }}
                    </p>

                </div>

            @endforeach

        </div>

    </div>
</section>


<div id="notification"
     class="fixed right-6 top-24 hidden rounded-xl bg-green-500 px-6 py-4 font-semibold shadow-xl">
    ✓ Interaction berhasil dijalankan!
</div>


<script>
    const menuButton = document.getElementById('menuButton');
    const navMenu = document.getElementById('navMenu');

    menuButton?.addEventListener('click', () => {
        navMenu.classList.toggle('hidden');
    });

    function showNotification() {
        const notification = document.getElementById('notification');

        notification.classList.remove('hidden');

        setTimeout(() => {
            notification.classList.add('hidden');
        }, 2500);
    }
</script>

</body>
</html>
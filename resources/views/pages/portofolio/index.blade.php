@extends('components.layout')

@section('title', 'Project Portfolio | NusaNext')

@section('content')
@php
    $projects = [
        [
            'slug' => 'porto-1',
            'title' => 'Dashboard Management',
            'category' => 'Web Application',
            'description' => 'Dashboard bisnis untuk memantau data, transaksi, dan aktivitas.',
            'gradient' => 'from-indigo-600 to-violet-500',
            'accent' => 'bg-indigo-500',
        ],
        [
            'slug' => 'porto-2',
            'title' => 'Online Store',
            'category' => 'E-Commerce',
            'description' => 'Toko online modern dengan katalog produk dan keranjang belanja.',
            'gradient' => 'from-emerald-500 to-teal-500',
            'accent' => 'bg-emerald-500',
        ],
        [
            'slug' => 'porto-3',
            'title' => 'Startup Landing Page',
            'category' => 'Landing Page',
            'description' => 'Landing page startup yang dirancang untuk memperkenalkan produk.',
            'gradient' => 'from-orange-500 to-pink-500',
            'accent' => 'bg-orange-500',
        ],
        [
            'slug' => 'porto-4',
            'title' => 'Bookly — Booking System',
            'category' => 'Booking & Appointment',
            'description' => 'Sistem pemesanan dan appointment untuk mengatur jadwal layanan.',
            'gradient' => 'from-sky-500 to-blue-700',
            'accent' => 'bg-sky-500',
        ],
        [
            'slug' => 'porto-5',
            'title' => 'FinTrack',
            'category' => 'Finance Dashboard',
            'description' => 'Dashboard keuangan pribadi untuk memantau saldo dan transaksi.',
            'gradient' => 'from-slate-800 to-slate-950',
            'accent' => 'bg-cyan-500',
        ],
    ];
@endphp

<section class="bg-slate-50 px-4 py-16 sm:px-6 lg:px-8"> <div class="mx-auto max-w-7xl">

        <div class="mx-auto mb-12 max-w-2xl text-center">
            <span class="inline-flex rounded-full bg-red-50 px-4 py-2 text-sm font-semibold text-red-700">
                PORTOFOLIO NUSANEXT
            </span>
            <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">
                Project yang pernah kami buat
            </h1>
            <p class="mt-4 text-lg leading-8 text-slate-600">
                Pilih project untuk melihat langsung tampilan dan interaksi UI-nya.
            </p>
        </div>

        <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($projects as $index => $project)
                <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <div class="relative h-52 overflow-hidden bg-gradient-to-br {{ $project['gradient'] }} p-5">
                        <div class="absolute inset-5 rounded-xl bg-white p-4 shadow-xl transition duration-300 group-hover:scale-[1.02]">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full {{ $project['accent'] }}"></span>
                                    <span class="h-2 w-16 rounded-full bg-slate-200"></span>
                                </div>
                                <span class="h-2 w-8 rounded-full bg-slate-100"></span>
                            </div>
                            <div class="mt-4 grid grid-cols-3 gap-2">
                                <div class="col-span-2 rounded-lg bg-slate-50 p-3">
                                    <span class="block h-2 w-12 rounded-full {{ $project['accent'] }}"></span>
                                    <span class="mt-2 block h-2 w-20 rounded-full bg-slate-200"></span>
                                    <span class="mt-2 block h-8 rounded-md bg-slate-100"></span>
                                </div>
                                <div class="space-y-2 rounded-lg bg-slate-50 p-2">
                                    <span class="block h-5 rounded bg-slate-100"></span>
                                    <span class="block h-5 rounded {{ $project['accent'] }} opacity-20"></span>
                                    <span class="block h-5 rounded bg-slate-100"></span>
                                </div>
                            </div>
                        </div>
                        {{-- <span class="absolute bottom-3 right-4 rounded-full bg-black/20 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                            Porto {{ $index + 1 }}
                        </span> --}}
                    </div>

                    <div class="p-6">
                        <p class="text-xs font-bold uppercase tracking-wider text-red-600">
                            {{ $project['category'] }}
                        </p>
                        <h2 class="mt-2 text-xl font-bold text-slate-900">
                            {{ $project['title'] }}
                        </h2>
                        <p class="mt-3 min-h-12 text-sm leading-6 text-slate-600">
                            {{ $project['description'] }}
                        </p>
                        <a href="{{ route('portofolio.detail', ['slug' => $project['slug']]) }}"
                           class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3 font-semibold text-white hover:bg-red-700"
                           aria-label="Live Show {{ $project['title'] }}">
                            Live Show
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection

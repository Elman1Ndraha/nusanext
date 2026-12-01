```blade
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Modern Booking & Appointment System Portfolio">

    <title>Bookly — Booking & Appointment System</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Inter, system-ui, sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        .hero-pattern {
            background-image:
                radial-gradient(circle at 20% 20%, rgba(59,130,246,.12) 0, transparent 30%),
                radial-gradient(circle at 80% 30%, rgba(6,182,212,.12) 0, transparent 30%),
                radial-gradient(circle at 50% 90%, rgba(37,99,235,.08) 0, transparent 30%);
        }

        .service-card {
            transition:
                transform .3s ease,
                box-shadow .3s ease,
                border-color .3s ease;
        }

        .service-card:hover {
            transform: translateY(-6px);
        }

        .service-card.active {
            border-color: rgb(37 99 235);
            box-shadow:
                0 20px 40px rgba(37,99,235,.12);
        }

        .calendar-day {
            transition: all .2s ease;
        }

        .calendar-day:hover {
            transform: translateY(-2px);
        }

        .calendar-day.active {
            background: rgb(37 99 235);
            color: white;
            box-shadow: 0 8px 20px rgba(37,99,235,.25);
        }

        .time-slot {
            transition: all .2s ease;
        }

        .time-slot.active {
            background: rgb(37 99 235);
            border-color: rgb(37 99 235);
            color: white;
        }

        .toast {
            transform: translateY(120px);
            opacity: 0;
            transition: all .3s ease;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .modal {
            opacity: 0;
            visibility: hidden;
            transition: all .25s ease;
        }

        .modal.show {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            transform: translateY(20px) scale(.98);
            transition: all .25s ease;
        }

        .modal.show .modal-content {
            transform: translateY(0) scale(1);
        }

    </style>

</head>


<body class="bg-slate-50 text-slate-900">


{{-- =========================================================
     NAVBAR
========================================================= --}}

<header class="fixed inset-x-0 top-0 z-50">

    <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 lg:px-8">

        <nav class="glass flex items-center justify-between rounded-2xl border border-white/60 px-5 py-4 shadow-lg">

            {{-- Logo --}}

            <a href="#home"
               class="flex items-center gap-3">

                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 font-black text-white shadow-lg shadow-blue-600/20">
                    B
                </div>

                <div>
                    <div class="text-lg font-black tracking-tight">
                        Book<span class="text-blue-600">ly</span>
                    </div>

                    <div class="hidden text-[10px] font-medium uppercase tracking-wider text-slate-400 sm:block">
                        Appointment System
                    </div>
                </div>

            </a>


            {{-- Desktop Navigation --}}

            <div class="hidden items-center gap-7 text-sm font-semibold text-slate-600 md:flex">

                <a href="#home"
                   class="transition hover:text-blue-600">
                    Home
                </a>

                <a href="#services"
                   class="transition hover:text-blue-600">
                    Services
                </a>

                <a href="#booking"
                   class="transition hover:text-blue-600">
                    Booking
                </a>

                <a href="#faq"
                   class="transition hover:text-blue-600">
                    FAQ
                </a>

            </div>

            <a href="{{ route('home') }}"
               class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                &larr; Back
            </a>


            {{-- Desktop CTA --}}

            <a href="#booking"
               class="hidden rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 md:inline-flex">
                Book Appointment
            </a>


            {{-- Mobile Menu Button --}}

            <button id="mobileMenuButton"
                    type="button"
                    class="rounded-xl border border-slate-200 p-2.5 text-slate-700 md:hidden">

                <svg class="h-5 w-5"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>

                </svg>

            </button>

        </nav>


        {{-- Mobile Menu --}}

        <div id="mobileMenu"
             class="mt-2 hidden rounded-2xl border border-white/60 bg-white p-4 shadow-xl md:hidden">

            <div class="flex flex-col gap-2">

                <a href="#home"
                   class="rounded-xl px-4 py-3 text-sm font-semibold hover:bg-slate-50">
                    Home
                </a>

                <a href="#services"
                   class="rounded-xl px-4 py-3 text-sm font-semibold hover:bg-slate-50">
                    Services
                </a>

                <a href="#booking"
                   class="rounded-xl px-4 py-3 text-sm font-semibold hover:bg-slate-50">
                    Booking
                </a>

                <a href="#faq"
                   class="rounded-xl px-4 py-3 text-sm font-semibold hover:bg-slate-50">
                    FAQ
                </a>

            </div>

        </div>

    </div>

</header>


{{-- =========================================================
     HERO
========================================================= --}}

<section id="home"
         class="hero-pattern relative overflow-hidden pt-36">

    <div class="absolute inset-x-0 top-0 -z-10 h-[650px] bg-gradient-to-b from-blue-50 via-white to-slate-50"></div>


    <div class="mx-auto grid max-w-7xl items-center gap-14 px-6 pb-24 lg:grid-cols-2 lg:px-8">


        {{-- Hero Content --}}

        <div>

            <div class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-4 py-2 text-sm font-semibold text-blue-600 shadow-sm">

                <span class="relative flex h-2.5 w-2.5">

                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-400 opacity-75"></span>

                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-green-500"></span>

                </span>

                Booking tersedia hari ini

            </div>


            <h1 class="mt-7 max-w-3xl text-5xl font-black leading-[1.05] tracking-tight text-slate-950 sm:text-6xl lg:text-7xl">

                Jadwalkan
                <span class="text-blue-600">
                    appointment
                </span>
                tanpa ribet.

            </h1>


            <p class="mt-7 max-w-xl text-lg leading-8 text-slate-600">

                Sistem booking modern yang membantu pelanggan
                memilih layanan, tanggal, waktu, dan melakukan
                reservasi hanya dalam beberapa langkah.

            </p>


            <div class="mt-9 flex flex-wrap gap-4">

                <a href="#booking"
                   class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 font-bold text-white shadow-xl shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">

                    Mulai Booking

                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M13 7l5 5m0 0l-5 5m5-5H6"/>

                    </svg>

                </a>


                <a href="#services"
                   class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-6 py-3.5 font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">

                    Lihat Layanan

                </a>

            </div>


            {{-- Hero Stats --}}

            <div class="mt-12 grid max-w-lg grid-cols-3 border-y border-slate-200 py-6">

                <div>

                    <p class="text-2xl font-black">
                        4.9/5
                    </p>

                    <p class="mt-1 text-xs text-slate-500">
                        Rating
                    </p>

                </div>

                <div class="border-l border-slate-200 pl-5">

                    <p class="text-2xl font-black">
                        12K+
                    </p>

                    <p class="mt-1 text-xs text-slate-500">
                        Booking
                    </p>

                </div>

                <div class="border-l border-slate-200 pl-5">

                    <p class="text-2xl font-black">
                        98%
                    </p>

                    <p class="mt-1 text-xs text-slate-500">
                        Satisfaction
                    </p>

                </div>

            </div>

        </div>


        {{-- Hero Preview --}}

        <div class="relative">

            <div class="absolute -inset-6 rounded-[3rem] bg-blue-600/10 blur-3xl"></div>


            <div class="relative rounded-[2rem] border border-slate-200 bg-white p-5 shadow-2xl shadow-slate-900/10 sm:p-7">


                {{-- Fake Browser Header --}}

                <div class="flex items-center justify-between border-b border-slate-100 pb-5">

                    <div class="flex items-center gap-2">

                        <span class="h-2.5 w-2.5 rounded-full bg-red-400"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-yellow-400"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-green-400"></span>

                    </div>

                    <div class="rounded-lg bg-slate-50 px-4 py-1.5 text-[10px] text-slate-400">
                        app.bookly.test
                    </div>

                </div>


                <div class="pt-6">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-xs font-medium text-slate-400">
                                Welcome back
                            </p>

                            <h3 class="mt-1 text-lg font-bold">
                                Today's Schedule
                            </h3>

                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                            📅
                        </div>

                    </div>


                    <div class="mt-6 grid grid-cols-3 gap-3">

                        <div class="rounded-xl bg-blue-50 p-4">

                            <p class="text-xs text-blue-500">
                                Today
                            </p>

                            <p class="mt-1 text-xl font-black text-blue-700">
                                08
                            </p>

                        </div>

                        <div class="rounded-xl bg-emerald-50 p-4">

                            <p class="text-xs text-emerald-500">
                                Done
                            </p>

                            <p class="mt-1 text-xl font-black text-emerald-700">
                                05
                            </p>

                        </div>

                        <div class="rounded-xl bg-orange-50 p-4">

                            <p class="text-xs text-orange-500">
                                Pending
                            </p>

                            <p class="mt-1 text-xl font-black text-orange-700">
                                03
                            </p>

                        </div>

                    </div>


                    <div class="mt-5 space-y-3">

                        @foreach([
                            ['09:00','Consultation','Andi Pratama','blue'],
                            ['11:30','Premium Service','Rina Amelia','violet'],
                            ['14:00','Business Meeting','Budi Santoso','orange']
                        ] as $appointment)

                            <div class="flex items-center gap-4 rounded-xl border border-slate-100 p-4">

                                <div class="text-sm font-bold text-slate-700">
                                    {{ $appointment[0] }}
                                </div>

                                <div class="h-10 w-px bg-slate-100"></div>

                                <div class="flex-1">

                                    <p class="text-sm font-bold">
                                        {{ $appointment[1] }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $appointment[2] }}
                                    </p>

                                </div>

                                <span class="hidden rounded-full bg-green-50 px-3 py-1 text-[10px] font-bold text-green-600 sm:block">
                                    Confirmed
                                </span>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
     SERVICES
========================================================= --}}

<section id="services"
         class="bg-white py-24">

    <div class="mx-auto max-w-7xl px-6 lg:px-8">


        <div class="mx-auto max-w-2xl text-center">

            <span class="text-sm font-bold uppercase tracking-wider text-blue-600">
                Our Services
            </span>

            <h2 class="mt-3 text-4xl font-black tracking-tight sm:text-5xl">
                Pilih layanan yang Anda butuhkan
            </h2>

            <p class="mt-5 leading-7 text-slate-600">
                Pilih layanan kemudian lanjutkan ke proses
                pemilihan tanggal dan waktu.
            </p>

        </div>


        <div class="mt-14 grid gap-6 md:grid-cols-3">


            @foreach([
                [
                    'id' => 'consultation',
                    'icon' => '💬',
                    'title' => 'Consultation',
                    'description' => 'Sesi konsultasi personal untuk membahas kebutuhan Anda.',
                    'price' => 'Rp 100.000',
                    'duration' => '60 menit'
                ],
                [
                    'id' => 'premium',
                    'icon' => '⭐',
                    'title' => 'Premium Service',
                    'description' => 'Layanan premium dengan pengalaman dan fasilitas terbaik.',
                    'price' => 'Rp 250.000',
                    'duration' => '90 menit'
                ],
                [
                    'id' => 'meeting',
                    'icon' => '🤝',
                    'title' => 'Business Meeting',
                    'description' => 'Ruang meeting profesional untuk kebutuhan bisnis.',
                    'price' => 'Rp 500.000',
                    'duration' => '120 menit'
                ]
            ] as $service)


                <div class="service-card cursor-pointer rounded-3xl border border-slate-200 bg-white p-7 shadow-sm"
                     data-service="{{ $service['id'] }}"
                     data-service-name="{{ $service['title'] }}"
                     data-service-price="{{ $service['price'] }}"
                     data-service-duration="{{ $service['duration'] }}">


                    <div class="flex items-start justify-between">

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-2xl">
                            {{ $service['icon'] }}
                        </div>

                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                            {{ $service['duration'] }}
                        </span>

                    </div>


                    <h3 class="mt-7 text-xl font-black">
                        {{ $service['title'] }}
                    </h3>


                    <p class="mt-3 min-h-[48px] text-sm leading-6 text-slate-500">
                        {{ $service['description'] }}
                    </p>


                    <div class="mt-7 flex items-center justify-between border-t border-slate-100 pt-5">

                        <div>

                            <p class="text-xs text-slate-400">
                                Starting from
                            </p>

                            <p class="mt-1 text-lg font-black text-blue-600">
                                {{ $service['price'] }}
                            </p>

                        </div>

                        <button
                            type="button"
                            class="select-service rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-blue-600">
                            Pilih
                        </button>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>


{{-- =========================================================
     BOOKING SECTION
========================================================= --}}

<section id="booking"
         class="bg-slate-50 py-24">

    <div class="mx-auto max-w-7xl px-6 lg:px-8">


        <div class="mb-12">

            <span class="text-sm font-bold uppercase tracking-wider text-blue-600">
                Online Booking
            </span>

            <h2 class="mt-3 text-4xl font-black tracking-tight">
                Buat appointment Anda
            </h2>

            <p class="mt-4 max-w-2xl text-slate-600">
                Pilih layanan, tanggal, dan waktu yang tersedia.
                Ringkasan booking akan diperbarui secara realtime.
            </p>

        </div>


        <div class="grid gap-7 lg:grid-cols-[1fr_360px]">


            {{-- Booking Form --}}

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">


                {{-- Step Indicator --}}

                <div class="mb-10 flex items-center gap-3">

                    <div class="flex items-center gap-2">

                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">
                            1
                        </span>

                        <span class="hidden text-sm font-semibold sm:inline">
                            Layanan
                        </span>

                    </div>

                    <div class="h-px flex-1 bg-slate-200"></div>

                    <div class="flex items-center gap-2">

                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">
                            2
                        </span>

                        <span class="hidden text-sm font-semibold sm:inline">
                            Tanggal
                        </span>

                    </div>

                    <div class="h-px flex-1 bg-slate-200"></div>

                    <div class="flex items-center gap-2">

                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-600 text-xs font-bold text-white">
                            3
                        </span>

                        <span class="hidden text-sm font-semibold sm:inline">
                            Waktu
                        </span>

                    </div>

                </div>


                {{-- Selected Service --}}

                <div>

                    <div class="flex items-center justify-between">

                        <h3 class="font-black">
                            1. Pilih layanan
                        </h3>

                        <span id="serviceStatus"
                              class="text-xs font-semibold text-slate-400">
                            Belum dipilih
                        </span>

                    </div>


                    <div class="mt-4 grid gap-3 sm:grid-cols-3">

                        @foreach([
                            ['Consultation','Rp 100.000'],
                            ['Premium Service','Rp 250.000'],
                            ['Business Meeting','Rp 500.000']
                        ] as $index => $service)

                            <button
                                type="button"
                                class="quick-service rounded-xl border border-slate-200 p-4 text-left transition hover:border-blue-400 hover:bg-blue-50"
                                data-name="{{ $service[0] }}"
                                data-price="{{ $service[1] }}">

                                <span class="text-xs text-slate-400">
                                    Service {{ $index + 1 }}
                                </span>

                                <span class="mt-1 block text-sm font-bold">
                                    {{ $service[0] }}
                                </span>

                                <span class="mt-2 block text-xs font-semibold text-blue-600">
                                    {{ $service[1] }}
                                </span>

                            </button>

                        @endforeach

                    </div>

                </div>


                {{-- Date Picker --}}

                <div class="mt-10 border-t border-slate-100 pt-10">

                    <div class="flex items-center justify-between">

                        <h3 class="font-black">
                            2. Pilih tanggal
                        </h3>

                        <span id="monthLabel"
                              class="text-sm font-semibold text-slate-500">
                            Agustus 2026
                        </span>

                    </div>


                    {{-- Weekdays --}}

                    <div class="mt-5 grid grid-cols-7 gap-2 text-center">

                        @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $day)

                            <div class="text-xs font-bold text-slate-400">
                                {{ $day }}
                            </div>

                        @endforeach

                    </div>


                    {{-- Calendar --}}

                    <div id="calendar"
                         class="mt-3 grid grid-cols-7 gap-2">

                        {{-- Generated by JavaScript --}}

                    </div>

                </div>


                {{-- Time --}}

                <div class="mt-10 border-t border-slate-100 pt-10">

                    <div class="flex items-center justify-between">

                        <h3 class="font-black">
                            3. Pilih waktu
                        </h3>

                        <span class="text-xs text-slate-400">
                            Waktu tersedia
                        </span>

                    </div>


                    <div id="timeSlots"
                         class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">

                        @foreach([
                            '09:00',
                            '10:30',
                            '11:30',
                            '13:00',
                            '14:00',
                            '15:30',
                            '16:30',
                            '18:00'
                        ] as $time)

                            <button
                                type="button"
                                class="time-slot rounded-xl border border-slate-200 px-4 py-3 text-sm font-bold hover:border-blue-500 hover:bg-blue-50"
                                data-time="{{ $time }}">

                                {{ $time }}

                            </button>

                        @endforeach

                    </div>

                </div>


                {{-- Customer Information --}}

                <div class="mt-10 border-t border-slate-100 pt-10">

                    <h3 class="font-black">
                        Informasi pelanggan
                    </h3>


                    <div class="mt-5 grid gap-5 sm:grid-cols-2">

                        <div>

                            <label class="text-sm font-semibold text-slate-700">
                                Nama lengkap
                            </label>

                            <input id="customerName"
                                   type="text"
                                   placeholder="Contoh: Agus Pratama"
                                   class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                        </div>


                        <div>

                            <label class="text-sm font-semibold text-slate-700">
                                Nomor WhatsApp
                            </label>

                            <input id="customerPhone"
                                   type="tel"
                                   placeholder="08xxxxxxxxxx"
                                   class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                        </div>

                    </div>


                    <div class="mt-5">

                        <label class="text-sm font-semibold text-slate-700">
                            Catatan
                        </label>

                        <textarea id="customerNote"
                                  rows="3"
                                  placeholder="Tambahkan catatan jika diperlukan..."
                                  class="mt-2 w-full resize-none rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"></textarea>

                    </div>

                </div>

            </div>


            {{-- Booking Summary --}}

            <aside>

                <div class="sticky top-28 rounded-3xl bg-slate-950 p-6 text-white shadow-xl sm:p-7">


                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Booking Summary
                            </p>

                            <h3 class="mt-1 text-xl font-black">
                                Appointment
                            </h3>

                        </div>

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600">
                            📅
                        </div>

                    </div>


                    <div class="my-7 h-px bg-white/10"></div>


                    <div class="space-y-6">


                        <div>

                            <p class="text-xs text-slate-500">
                                Layanan
                            </p>

                            <p id="summaryService"
                               class="mt-1 font-bold">
                                Belum dipilih
                            </p>

                        </div>


                        <div>

                            <p class="text-xs text-slate-500">
                                Tanggal
                            </p>

                            <p id="summaryDate"
                               class="mt-1 font-bold">
                                Belum dipilih
                            </p>

                        </div>


                        <div>

                            <p class="text-xs text-slate-500">
                                Waktu
                            </p>

                            <p id="summaryTime"
                               class="mt-1 font-bold">
                                Belum dipilih
                            </p>

                        </div>


                        <div>

                            <p class="text-xs text-slate-500">
                                Durasi
                            </p>

                            <p id="summaryDuration"
                               class="mt-1 font-bold">
                                -
                            </p>

                        </div>

                    </div>


                    <div class="my-7 h-px bg-white/10"></div>


                    <div class="flex items-end justify-between">

                        <div>

                            <p class="text-xs text-slate-500">
                                Total
                            </p>

                            <p id="summaryPrice"
                               class="mt-1 text-2xl font-black">
                                Rp 0
                            </p>

                        </div>

                        <span class="rounded-full bg-green-500/10 px-3 py-1 text-xs font-bold text-green-400">
                            Secure
                        </span>

                    </div>


                    <button id="confirmButton"
                            type="button"
                            class="mt-7 w-full rounded-xl bg-blue-600 py-4 font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-500 disabled:cursor-not-allowed disabled:opacity-40">

                        Konfirmasi Booking

                    </button>


                    <p class="mt-4 text-center text-[11px] leading-5 text-slate-500">
                        Dengan melakukan booking, Anda menyetujui
                        ketentuan layanan yang berlaku.
                    </p>

                </div>

            </aside>

        </div>

    </div>

</section>


{{-- =========================================================
     WHY BOOKLY
========================================================= --}}

<section class="bg-white py-24">

    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        <div class="grid gap-14 lg:grid-cols-2 lg:items-center">


            <div>

                <span class="text-sm font-bold uppercase tracking-wider text-blue-600">
                    Why Bookly?
                </span>

                <h2 class="mt-3 text-4xl font-black tracking-tight">
                    Dibuat untuk pengalaman booking yang lebih baik.
                </h2>

                <p class="mt-5 leading-7 text-slate-600">
                    Setiap bagian sistem dirancang untuk mengurangi
                    langkah yang tidak diperlukan dan membuat proses
                    reservasi menjadi lebih sederhana.
                </p>


                <div class="mt-8 space-y-5">

                    @foreach([
                        ['⚡','Fast Booking','Proses reservasi hanya membutuhkan beberapa langkah.'],
                        ['🔒','Secure','Data pelanggan dan booking tersimpan dengan aman.'],
                        ['📱','Responsive','Dapat digunakan dengan nyaman melalui smartphone.'],
                        ['🔔','Notification','Pelanggan mendapatkan informasi appointment secara realtime.']
                    ] as $item)

                        <div class="flex gap-4">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50">
                                {{ $item[0] }}
                            </div>

                            <div>

                                <h3 class="font-bold">
                                    {{ $item[1] }}
                                </h3>

                                <p class="mt-1 text-sm leading-6 text-slate-500">
                                    {{ $item[2] }}
                                </p>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>


            <div class="relative">

                <div class="absolute inset-0 rounded-[3rem] bg-blue-100 blur-3xl"></div>

                <div class="relative rounded-[2rem] border border-slate-200 bg-slate-50 p-7">

                    <div class="rounded-2xl bg-white p-6 shadow-xl">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-xs text-slate-400">
                                    Appointment Status
                                </p>

                                <h3 class="mt-1 text-xl font-black">
                                    Today's Overview
                                </h3>

                            </div>

                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-600">
                                Live
                            </span>

                        </div>


                        <div class="mt-7 h-3 overflow-hidden rounded-full bg-slate-100">

                            <div class="h-full w-[78%] rounded-full bg-blue-600"></div>

                        </div>


                        <div class="mt-3 flex justify-between text-xs text-slate-400">

                            <span>
                                78% booked
                            </span>

                            <span>
                                22% available
                            </span>

                        </div>


                        <div class="mt-7 grid grid-cols-2 gap-4">

                            <div class="rounded-2xl bg-blue-50 p-5">

                                <p class="text-xs text-blue-500">
                                    Total Booking
                                </p>

                                <p class="mt-2 text-3xl font-black text-blue-700">
                                    48
                                </p>

                            </div>

                            <div class="rounded-2xl bg-green-50 p-5">

                                <p class="text-xs text-green-500">
                                    Completed
                                </p>

                                <p class="mt-2 text-3xl font-black text-green-700">
                                    35
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
     FAQ
========================================================= --}}

<section id="faq"
         class="bg-slate-50 py-24">

    <div class="mx-auto max-w-3xl px-6">

        <div class="text-center">

            <span class="text-sm font-bold uppercase tracking-wider text-blue-600">
                FAQ
            </span>

            <h2 class="mt-3 text-4xl font-black">
                Frequently Asked Questions
            </h2>

        </div>


        <div class="mt-12 space-y-3">

            @foreach([
                [
                    'Bagaimana cara melakukan booking?',
                    'Pilih layanan, tanggal, waktu, kemudian isi informasi pelanggan dan klik Konfirmasi Booking.'
                ],
                [
                    'Apakah bisa melakukan reschedule?',
                    'Bisa. Reschedule dapat dilakukan dengan menghubungi customer service sebelum jadwal appointment.'
                ],
                [
                    'Apakah tersedia pembayaran online?',
                    'Pada versi demo ini pembayaran belum diaktifkan. Sistem dapat dikembangkan dengan payment gateway.'
                ],
                [
                    'Apakah sistem responsive?',
                    'Ya. Tampilan dirancang responsive untuk desktop, tablet, dan smartphone.'
                ]
            ] as $index => $faq)

                <div class="faq-item overflow-hidden rounded-2xl border border-slate-200 bg-white">

                    <button
                        type="button"
                        class="faq-button flex w-full items-center justify-between gap-5 p-5 text-left">

                        <span class="font-bold">
                            {{ $faq[0] }}
                        </span>

                        <span class="faq-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                            +
                        </span>

                    </button>


                    <div class="faq-answer hidden border-t border-slate-100 px-5 pb-5 pt-4 text-sm leading-7 text-slate-500">

                        {{ $faq[1] }}

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>


{{-- =========================================================
     CTA
========================================================= --}}

<section class="bg-blue-600 py-20 text-white">

    <div class="mx-auto max-w-4xl px-6 text-center">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 text-3xl">
            📅
        </div>

        <h2 class="mt-7 text-4xl font-black sm:text-5xl">
            Ready to book?
        </h2>

        <p class="mx-auto mt-5 max-w-xl leading-7 text-blue-100">
            Pilih layanan dan jadwalkan appointment
            Anda sekarang.
        </p>

        <a href="#booking"
           class="mt-8 inline-flex rounded-xl bg-white px-7 py-3.5 font-bold text-blue-600 shadow-xl transition hover:-translate-y-1">
            Book Appointment
        </a>

    </div>

</section>


{{-- =========================================================
     FOOTER
========================================================= --}}

<footer class="bg-slate-950 py-10 text-white">

    <div class="mx-auto flex max-w-7xl flex-col gap-5 px-6 sm:flex-row sm:items-center sm:justify-between lg:px-8">

        <div>

            <div class="text-xl font-black">
                Book<span class="text-blue-500">ly</span>
            </div>

            <p class="mt-1 text-sm text-slate-500">
                Modern Booking & Appointment System
            </p>

        </div>

        <p class="text-sm text-slate-500">
            Portfolio Demo © {{ date('Y') }}
        </p>

    </div>

</footer>


{{-- =========================================================
     CONFIRMATION MODAL
========================================================= --}}

<div id="confirmationModal"
     class="modal fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/70 p-5 backdrop-blur-sm">


    <div class="modal-content w-full max-w-md rounded-3xl bg-white p-7 text-slate-900 shadow-2xl sm:p-8">


        <div class="text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-3xl">
                ✓
            </div>

            <h3 class="mt-5 text-2xl font-black">
                Booking Berhasil!
            </h3>

            <p class="mt-3 text-sm leading-6 text-slate-500">
                Demo booking Anda berhasil dibuat.
                Berikut detail appointment:
            </p>

        </div>


        <div class="mt-7 rounded-2xl bg-slate-50 p-5">

            <div class="space-y-4 text-sm">

                <div class="flex justify-between gap-5">

                    <span class="text-slate-500">
                        Nama
                    </span>

                    <span id="modalName"
                          class="font-bold text-right">
                        -
                    </span>

                </div>

                <div class="flex justify-between gap-5">

                    <span class="text-slate-500">
                        Layanan
                    </span>

                    <span id="modalService"
                          class="font-bold text-right">
                        -
                    </span>

                </div>

                <div class="flex justify-between gap-5">

                    <span class="text-slate-500">
                        Tanggal
                    </span>

                    <span id="modalDate"
                          class="font-bold text-right">
                        -
                    </span>

                </div>

                <div class="flex justify-between gap-5">

                    <span class="text-slate-500">
                        Waktu
                    </span>

                    <span id="modalTime"
                          class="font-bold text-right">
                        -
                    </span>

                </div>

            </div>

        </div>


        <button id="closeModal"
                type="button"
                class="mt-6 w-full rounded-xl bg-slate-900 py-3.5 font-bold text-white transition hover:bg-blue-600">

            Selesai

        </button>

    </div>

</div>


{{-- =========================================================
     TOAST
========================================================= --}}

<div id="toast"
     class="toast fixed bottom-6 left-1/2 z-[120] -translate-x-1/2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white shadow-2xl">

    <span id="toastMessage">
        Berhasil
    </span>

</div>


{{-- =========================================================
     JAVASCRIPT
========================================================= --}}

<script>

    /*
    |--------------------------------------------------------------------------
    | State
    |--------------------------------------------------------------------------
    */

    const bookingState = {

        service: null,

        price: 0,

        duration: '-',

        date: null,

        time: null,

        name: '',

        phone: '',

        note: ''

    };


    /*
    |--------------------------------------------------------------------------
    | Mobile Menu
    |--------------------------------------------------------------------------
    */

    const mobileMenuButton =
        document.getElementById('mobileMenuButton');

    const mobileMenu =
        document.getElementById('mobileMenu');


    mobileMenuButton.addEventListener('click', function () {

        mobileMenu.classList.toggle('hidden');

    });


    document
        .querySelectorAll('#mobileMenu a')
        .forEach(link => {

            link.addEventListener('click', function () {

                mobileMenu.classList.add('hidden');

            });

        });


    /*
    |--------------------------------------------------------------------------
    | Toast
    |--------------------------------------------------------------------------
    */

    let toastTimeout;


    function showToast(message) {

        const toast =
            document.getElementById('toast');

        const toastMessage =
            document.getElementById('toastMessage');


        toastMessage.textContent = message;

        toast.classList.add('show');


        clearTimeout(toastTimeout);


        toastTimeout = setTimeout(() => {

            toast.classList.remove('show');

        }, 2500);

    }


    /*
    |--------------------------------------------------------------------------
    | Format Currency
    |--------------------------------------------------------------------------
    */

    function parsePrice(price) {

        return parseInt(
            price.replace(/\D/g, ''),
            10
        ) || 0;

    }


    function formatCurrency(value) {

        return new Intl.NumberFormat(
            'id-ID',
            {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }
        ).format(value);

    }


    /*
    |--------------------------------------------------------------------------
    | Service Selection
    |--------------------------------------------------------------------------
    */

    const serviceCards =
        document.querySelectorAll('.service-card');


    serviceCards.forEach(card => {

        card.addEventListener('click', function () {

            const serviceName =
                this.dataset.serviceName;

            const servicePrice =
                this.dataset.servicePrice;


            bookingState.service =
                serviceName;

            bookingState.price =
                parsePrice(servicePrice);


            bookingState.duration =
                serviceName === 'Consultation'
                    ? '60 menit'
                    : serviceName === 'Premium Service'
                        ? '90 menit'
                        : '120 menit';


            serviceCards.forEach(item => {

                item.classList.remove('active');

            });


            this.classList.add('active');


            updateSummary();


            showToast(
                `${serviceName} dipilih`
            );


            document
                .getElementById('booking')
                .scrollIntoView({
                    behavior: 'smooth'
                });

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Quick Service
    |--------------------------------------------------------------------------
    */

    const quickServices =
        document.querySelectorAll('.quick-service');


    quickServices.forEach(button => {

        button.addEventListener('click', function () {

            const serviceName =
                this.dataset.name;

            const servicePrice =
                this.dataset.price;


            bookingState.service =
                serviceName;

            bookingState.price =
                parsePrice(servicePrice);


            bookingState.duration =
                serviceName === 'Consultation'
                    ? '60 menit'
                    : serviceName === 'Premium Service'
                        ? '90 menit'
                        : '120 menit';


            quickServices.forEach(item => {

                item.classList.remove(
                    'border-blue-500',
                    'bg-blue-50'
                );

            });


            this.classList.add(
                'border-blue-500',
                'bg-blue-50'
            );


            updateSummary();


            showToast(
                `${serviceName} dipilih`
            );

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Calendar
    |--------------------------------------------------------------------------
    */

    const calendar =
        document.getElementById('calendar');


    const monthNames = [
        'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];


    const currentDate =
        new Date(2026, 7, 1);


    function generateCalendar() {

        calendar.innerHTML = '';


        const year =
            currentDate.getFullYear();

        const month =
            currentDate.getMonth();


        const firstDay =
            new Date(year, month, 1).getDay();


        const adjustedFirstDay =
            firstDay === 0
                ? 6
                : firstDay - 1;


        const daysInMonth =
            new Date(
                year,
                month + 1,
                0
            ).getDate();


        for (
            let i = 0;
            i < adjustedFirstDay;
            i++
        ) {

            const empty =
                document.createElement('div');

            calendar.appendChild(empty);

        }


        for (
            let day = 1;
            day <= daysInMonth;
            day++
        ) {

            const button =
                document.createElement('button');


            button.type = 'button';


            button.className =
                'calendar-day rounded-xl border border-slate-100 p-2.5 text-sm font-semibold hover:border-blue-400 hover:bg-blue-50';


            button.textContent =
                day;


            button.dataset.day =
                day;


            button.addEventListener(
                'click',
                function () {

                    document
                        .querySelectorAll('.calendar-day')
                        .forEach(item => {

                            item.classList.remove(
                                'active'
                            );

                        });


                    this.classList.add(
                        'active'
                    );


                    bookingState.date =
                        `${day} ${monthNames[month]} ${year}`;


                    updateSummary();


                    showToast(
                        `Tanggal ${bookingState.date} dipilih`
                    );

                }
            );


            calendar.appendChild(button);

        }

    }


    generateCalendar();


    /*
    |--------------------------------------------------------------------------
    | Time Selection
    |--------------------------------------------------------------------------
    */

    const timeSlots =
        document.querySelectorAll('.time-slot');


    timeSlots.forEach(slot => {

        slot.addEventListener('click', function () {

            timeSlots.forEach(item => {

                item.classList.remove(
                    'active'
                );

            });


            this.classList.add('active');


            bookingState.time =
                this.dataset.time;


            updateSummary();


            showToast(
                `Jam ${bookingState.time} dipilih`
            );

        });

    });


    /*
    |--------------------------------------------------------------------------
    | Summary
    |--------------------------------------------------------------------------
    */

    function updateSummary() {

        document
            .getElementById('summaryService')
            .textContent =
            bookingState.service || 'Belum dipilih';


        document
            .getElementById('summaryDate')
            .textContent =
            bookingState.date || 'Belum dipilih';


        document
            .getElementById('summaryTime')
            .textContent =
            bookingState.time || 'Belum dipilih';


        document
            .getElementById('summaryDuration')
            .textContent =
            bookingState.duration || '-';


        document
            .getElementById('summaryPrice')
            .textContent =
            formatCurrency(
                bookingState.price
            );


        document
            .getElementById('serviceStatus')
            .textContent =
            bookingState.service
                ? 'Sudah dipilih'
                : 'Belum dipilih';

    }


    /*
    |--------------------------------------------------------------------------
    | Form Validation
    |--------------------------------------------------------------------------
    */

    function validateBooking() {

        const name =
            document
                .getElementById('customerName')
                .value
                .trim();


        const phone =
            document
                .getElementById('customerPhone')
                .value
                .trim();


        bookingState.name =
            name;

        bookingState.phone =
            phone;


        bookingState.note =
            document
                .getElementById('customerNote')
                .value
                .trim();


        if (!bookingState.service) {

            showToast(
                'Silakan pilih layanan terlebih dahulu.'
            );

            return false;

        }


        if (!bookingState.date) {

            showToast(
                'Silakan pilih tanggal booking.'
            );

            return false;

        }


        if (!bookingState.time) {

            showToast(
                'Silakan pilih waktu booking.'
            );

            return false;

        }


        if (!name) {

            showToast(
                'Nama pelanggan wajib diisi.'
            );

            document
                .getElementById('customerName')
                .focus();

            return false;

        }


        if (!phone) {

            showToast(
                'Nomor WhatsApp wajib diisi.'
            );

            document
                .getElementById('customerPhone')
                .focus();

            return false;

        }


        return true;

    }


    /*
    |--------------------------------------------------------------------------
    | Confirmation Modal
    |--------------------------------------------------------------------------
    */

    const confirmationModal =
        document.getElementById(
            'confirmationModal'
        );


    document
        .getElementById('confirmButton')
        .addEventListener('click', function () {


            if (!validateBooking()) {

                return;

            }


            document
                .getElementById('modalName')
                .textContent =
                bookingState.name;


            document
                .getElementById('modalService')
                .textContent =
                bookingState.service;


            document
                .getElementById('modalDate')
                .textContent =
                bookingState.date;


            document
                .getElementById('modalTime')
                .textContent =
                bookingState.time;


            confirmationModal.classList.add(
                'show'
            );


            document.body.classList.add(
                'overflow-hidden'
            );

        });


    document
        .getElementById('closeModal')
        .addEventListener('click', function () {

            confirmationModal.classList.remove(
                'show'
            );

            document.body.classList.remove(
                'overflow-hidden'
            );

        });


    confirmationModal.addEventListener(
        'click',
        function (event) {

            if (
                event.target ===
                confirmationModal
            ) {

                confirmationModal.classList.remove(
                    'show'
                );

                document.body.classList.remove(
                    'overflow-hidden'
                );

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | FAQ Accordion
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.faq-button')
        .forEach(button => {

            button.addEventListener(
                'click',
                function () {

                    const item =
                        this.closest('.faq-item');


                    const answer =
                        item.querySelector(
                            '.faq-answer'
                        );


                    const icon =
                        item.querySelector(
                            '.faq-icon'
                        );


                    const isOpen =
                        !answer.classList.contains(
                            'hidden'
                        );


                    document
                        .querySelectorAll('.faq-answer')
                        .forEach(element => {

                            element.classList.add(
                                'hidden'
                            );

                        });


                    document
                        .querySelectorAll('.faq-icon')
                        .forEach(element => {

                            element.textContent =
                                '+';

                        });


                    if (!isOpen) {

                        answer.classList.remove(
                            'hidden'
                        );

                        icon.textContent =
                            '−';

                    }

                }
            );

        });


    /*
    |--------------------------------------------------------------------------
    | Escape Key
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape'
            ) {

                confirmationModal.classList.remove(
                    'show'
                );

                document.body.classList.remove(
                    'overflow-hidden'
                );

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Initial State
    |--------------------------------------------------------------------------
    */

    updateSummary();

</script>


</body>

</html>
```

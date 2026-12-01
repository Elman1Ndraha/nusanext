<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="FinTrack - Personal Finance Dashboard">

    <title>FinTrack — Personal Finance Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif']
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

        .sidebar {
            transition: transform .3s ease;
        }

        .overlay {
            transition: opacity .3s ease;
        }

        .transaction-row {
            transition: all .2s ease;
        }

        .transaction-row:hover {
            transform: translateX(3px);
        }

        .chart-bar {
            height: 0;
            transition: height .8s cubic-bezier(.4,0,.2,1);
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

        .toast {
            transform: translateY(100px);
            opacity: 0;
            transition: all .3s ease;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .progress-fill {
            width: 0;
            transition: width 1s ease;
        }

        .number-animation {
            transition: all .5s ease;
        }

        @media (max-width: 1023px) {

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

        }

    </style>

</head>


<body class="bg-slate-100 text-slate-900 transition-colors duration-300 dark:bg-slate-950 dark:text-white">


{{-- =========================================================
     MOBILE OVERLAY
========================================================= --}}

<div id="sidebarOverlay"
     class="overlay fixed inset-0 z-40 hidden bg-slate-950/60 opacity-0 lg:hidden">
</div>


{{-- =========================================================
     SIDEBAR
========================================================= --}}

<aside id="sidebar"
       class="sidebar fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900 lg:translate-x-0">

    {{-- Logo --}}

    <div class="flex h-20 items-center border-b border-slate-100 px-6 dark:border-slate-800">

        <a href="#"
           class="flex items-center gap-3">

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-xl font-black text-white shadow-lg shadow-blue-600/20">
                F
            </div>

            <div>

                <div class="text-xl font-black tracking-tight">
                    Fin<span class="text-blue-600">Track</span>
                </div>

                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                    Finance Dashboard
                </div>

            </div>

        </a>

    </div>


    {{-- Navigation --}}

    <div class="flex-1 overflow-y-auto px-4 py-6">

        <p class="px-3 text-[10px] font-black uppercase tracking-widest text-slate-400">
            Main Menu
        </p>


        <nav class="mt-4 space-y-1">

            <a href="#dashboard"
               class="flex items-center gap-3 rounded-xl bg-blue-50 px-4 py-3 text-sm font-bold text-blue-600 dark:bg-blue-500/10">

                <span class="text-lg">
                    ▦
                </span>

                Dashboard

            </a>


            <a href="#transactions"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-blue-600 dark:text-slate-400 dark:hover:bg-slate-800">

                <span class="text-lg">
                    ⇄
                </span>

                Transactions

            </a>


            <a href="#budget"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-blue-600 dark:text-slate-400 dark:hover:bg-slate-800">

                <span class="text-lg">
                    ◉
                </span>

                Budget

            </a>


            <a href="#reports"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-blue-600 dark:text-slate-400 dark:hover:bg-slate-800">

                <span class="text-lg">
                    ▥
                </span>

                Reports

            </a>

        </nav>


        <p class="mt-10 px-3 text-[10px] font-black uppercase tracking-widest text-slate-400">
            Settings
        </p>


        <nav class="mt-4 space-y-1">

            <button
                id="themeToggle"
                type="button"
                class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-blue-600 dark:text-slate-400 dark:hover:bg-slate-800">

                <span id="themeIcon"
                      class="text-lg">
                    ☾
                </span>

                <span id="themeText">
                    Dark Mode
                </span>

            </button>


            <a href="#"
               class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-blue-600 dark:text-slate-400 dark:hover:bg-slate-800">

                <span class="text-lg">
                    ⚙
                </span>

                Settings

            </a>

        </nav>

    </div>


    {{-- User Profile --}}

    <div class="border-t border-slate-100 p-4 dark:border-slate-800">

        <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3 dark:bg-slate-800">

            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 font-bold text-white">
                AP
            </div>

            <div class="min-w-0 flex-1">

                <p class="truncate text-sm font-bold">
                    Agus Pratama
                </p>

                <p class="truncate text-xs text-slate-400">
                    Personal Account
                </p>

            </div>

            <button
                type="button"
                class="text-slate-400 hover:text-slate-700 dark:hover:text-white">
                ⋮
            </button>

        </div>

    </div>

</aside>


{{-- =========================================================
     MAIN CONTENT
========================================================= --}}

<main class="min-h-screen lg:pl-72">


    {{-- =====================================================
         TOP NAVBAR
    ====================================================== --}}

    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur dark:border-slate-800 dark:bg-slate-950/90">

        <div class="flex h-20 items-center justify-between px-5 sm:px-8 lg:px-10">


            {{-- Mobile Menu --}}

            <button
                id="menuButton"
                type="button"
                class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 lg:hidden dark:border-slate-700 dark:text-slate-300">

                ☰

            </button>


            <div class="hidden md:block">

                <p class="text-xs font-semibold text-slate-400">
                    Sunday, August 16, 2026
                </p>

                <h1 class="mt-1 text-xl font-black">
                    Good evening, Agus 👋
                </h1>

            </div>


            <div class="ml-auto flex items-center gap-3">

                <a href="{{ route('home') }}"
                   class="inline-flex items-center rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
                    &larr; Back
                </a>

                {{-- Search --}}

                <button
                    type="button"
                    class="hidden h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-500 hover:bg-slate-50 sm:flex dark:border-slate-700 dark:hover:bg-slate-800">

                    ⌕

                </button>


                {{-- Notification --}}

                <button
                    type="button"
                    class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-500 hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">

                    🔔

                    <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-red-500"></span>

                </button>


                {{-- Add Transaction --}}

                <button
                    id="openTransactionModal"
                    type="button"
                    class="hidden rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 sm:inline-flex">

                    + Add Transaction

                </button>

            </div>

        </div>

    </header>


    {{-- =====================================================
         DASHBOARD
    ====================================================== --}}

    <section id="dashboard"
             class="px-5 py-7 sm:px-8 lg:px-10 lg:py-10">


        {{-- Mobile Heading --}}

        <div class="mb-6 md:hidden">

            <p class="text-xs font-semibold text-slate-400">
                Sunday, August 16, 2026
            </p>

            <h1 class="mt-1 text-xl font-black">
                Good evening, Nusanext 👋
            </h1>

        </div>


        {{-- Balance Card --}}

        <div class="overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-blue-600 to-indigo-700 p-6 text-white shadow-xl shadow-blue-600/20 sm:p-8">

            <div class="grid gap-8 lg:grid-cols-[1fr_auto] lg:items-center">


                <div>

                    <div class="flex items-center gap-2">

                        <span class="text-sm font-semibold text-blue-100">
                            Total Balance
                        </span>

                        <button
                            id="toggleBalance"
                            type="button"
                            class="text-blue-100 transition hover:text-white">

                            👁

                        </button>

                    </div>


                    <div id="balanceValue"
                         class="number-animation mt-3 text-4xl font-black tracking-tight sm:text-5xl">

                        Rp 12.450.000

                    </div>


                    <div class="mt-4 flex flex-wrap items-center gap-3">

                        <span class="inline-flex items-center gap-1 rounded-full bg-green-400/20 px-3 py-1 text-xs font-bold text-green-100">

                            ↑ 12.5%

                        </span>

                        <span class="text-sm text-blue-100">
                            dibanding bulan lalu
                        </span>

                    </div>

                </div>


                <div class="grid grid-cols-2 gap-3 sm:gap-4">


                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">

                        <div class="flex items-center gap-2 text-blue-100">

                            <span>
                                ↗
                            </span>

                            <span class="text-xs font-semibold">
                                Income
                            </span>

                        </div>

                        <p class="mt-2 text-xl font-black">
                            Rp 8.500K
                        </p>

                        <p class="mt-1 text-[11px] text-green-200">
                            +8.4%
                        </p>

                    </div>


                    <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">

                        <div class="flex items-center gap-2 text-blue-100">

                            <span>
                                ↘
                            </span>

                            <span class="text-xs font-semibold">
                                Expense
                            </span>

                        </div>

                        <p class="mt-2 text-xl font-black">
                            Rp 4.250K
                        </p>

                        <p class="mt-1 text-[11px] text-red-200">
                            +3.2%
                        </p>

                    </div>

                </div>

            </div>

        </div>


        {{-- Stats --}}

        <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">


            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                <div class="flex items-center justify-between">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl dark:bg-emerald-500/10">
                        💰
                    </div>

                    <span class="text-xs font-bold text-emerald-500">
                        +8.4%
                    </span>

                </div>

                <p class="mt-5 text-xs font-semibold text-slate-400">
                    Monthly Income
                </p>

                <p class="mt-1 text-2xl font-black">
                    Rp 8.500.000
                </p>

            </div>


            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                <div class="flex items-center justify-between">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-xl dark:bg-red-500/10">
                        💸
                    </div>

                    <span class="text-xs font-bold text-red-500">
                        +3.2%
                    </span>

                </div>

                <p class="mt-5 text-xs font-semibold text-slate-400">
                    Monthly Expense
                </p>

                <p class="mt-1 text-2xl font-black">
                    Rp 4.250.000
                </p>

            </div>


            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                <div class="flex items-center justify-between">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-xl dark:bg-purple-500/10">
                        📊
                    </div>

                    <span class="text-xs font-bold text-purple-500">
                        52%
                    </span>

                </div>

                <p class="mt-5 text-xs font-semibold text-slate-400">
                    Saving Rate
                </p>

                <p class="mt-1 text-2xl font-black">
                    50%
                </p>

            </div>


            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                <div class="flex items-center justify-between">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-xl dark:bg-orange-500/10">
                        🎯
                    </div>

                    <span class="text-xs font-bold text-orange-500">
                        On Track
                    </span>

                </div>

                <p class="mt-5 text-xs font-semibold text-slate-400">
                    Monthly Budget
                </p>

                <p class="mt-1 text-2xl font-black">
                    68%
                </p>

            </div>

        </div>


        {{-- =================================================
             CHART + BUDGET
        ================================================== --}}

        <div class="mt-6 grid gap-6 xl:grid-cols-[1.5fr_1fr]">


            {{-- Expense Chart --}}

            <div id="reports"
                 class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-7">


                <div class="flex flex-wrap items-center justify-between gap-4">

                    <div>

                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Financial Overview
                        </p>

                        <h2 class="mt-1 text-xl font-black">
                            Income vs Expense
                        </h2>

                    </div>


                    <select
                        id="chartFilter"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold outline-none dark:border-slate-700 dark:bg-slate-800">

                        <option value="6">
                            Last 6 months
                        </option>

                        <option value="12">
                            Last 12 months
                        </option>

                    </select>

                </div>


                {{-- Chart --}}

                <div class="mt-8 flex h-64 gap-3 sm:gap-5">


                    {{-- Y Axis --}}

                    <div class="flex w-10 flex-col justify-between pb-7 text-right text-[10px] text-slate-400">

                        <span>
                            10M
                        </span>

                        <span>
                            7.5M
                        </span>

                        <span>
                            5M
                        </span>

                        <span>
                            2.5M
                        </span>

                        <span>
                            0
                        </span>

                    </div>


                    {{-- Bars --}}

                    <div id="chartContainer"
                         class="flex flex-1 items-end justify-between gap-2 border-b border-l border-slate-100 px-2 pb-0 dark:border-slate-800">

                        @foreach([
                            ['Mar',72,42],
                            ['Apr',68,35],
                            ['May',80,46],
                            ['Jun',75,40],
                            ['Jul',88,52],
                            ['Aug',85,43]
                        ] as $item)

                            <div class="flex h-full flex-1 flex-col justify-end gap-2">

                                <div class="flex h-full items-end justify-center gap-1 sm:gap-2">

                                    <div
                                        class="chart-bar w-3 rounded-t-md bg-blue-600 sm:w-5"
                                        data-height="{{ $item[1] }}%">

                                    </div>

                                    <div
                                        class="chart-bar w-3 rounded-t-md bg-red-400 sm:w-5"
                                        data-height="{{ $item[2] }}%">

                                    </div>

                                </div>

                                <span class="text-center text-[10px] font-semibold text-slate-400">
                                    {{ $item[0] }}
                                </span>

                            </div>

                        @endforeach

                    </div>

                </div>


                {{-- Legend --}}

                <div class="mt-6 flex gap-6">

                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">

                        <span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span>

                        Income

                    </div>

                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">

                        <span class="h-2.5 w-2.5 rounded-full bg-red-400"></span>

                        Expense

                    </div>

                </div>

            </div>


            {{-- Budget --}}

            <div id="budget"
                 class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-7">


                <div class="flex items-center justify-between">

                    <div>

                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Monthly Budget
                        </p>

                        <h2 class="mt-1 text-xl font-black">
                            August 2026
                        </h2>

                    </div>

                    <button
                        type="button"
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-500 hover:bg-blue-50 hover:text-blue-600 dark:bg-slate-800">

                        ⋮

                    </button>

                </div>


                <div class="mt-7 flex items-end justify-between">

                    <div>

                        <p class="text-3xl font-black">
                            Rp 4.250.000
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            of Rp 6.250.000 budget
                        </p>

                    </div>

                    <div class="text-right">

                        <p class="text-xl font-black text-blue-600">
                            68%
                        </p>

                        <p class="text-xs text-slate-400">
                            used
                        </p>

                    </div>

                </div>


                <div class="mt-5 h-3 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">

                    <div
                        id="budgetProgress"
                        class="progress-fill h-full rounded-full bg-blue-600"
                        data-progress="68">
                    </div>

                </div>


                <div class="mt-8 space-y-5">


                    @foreach([
                        ['Food & Dining','Rp 1.450.000','72%','🍔'],
                        ['Transport','Rp 850.000','57%','🚗'],
                        ['Shopping','Rp 1.250.000','83%','🛍️'],
                        ['Entertainment','Rp 700.000','47%','🎮']
                    ] as $budget)

                        <div>

                            <div class="flex items-center justify-between">

                                <div class="flex items-center gap-3">

                                    <span class="text-lg">
                                        {{ $budget[3] }}
                                    </span>

                                    <span class="text-sm font-bold">
                                        {{ $budget[0] }}
                                    </span>

                                </div>

                                <span class="text-xs font-semibold text-slate-400">
                                    {{ $budget[1] }}
                                </span>

                            </div>


                            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">

                                <div
                                    class="progress-fill h-full rounded-full bg-blue-500"
                                    data-progress="{{ rtrim($budget[2], '%') }}">
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>


        {{-- =================================================
             TRANSACTIONS
        ================================================== --}}

        <section id="transactions"
                 class="mt-6 rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">


            <div class="flex flex-col gap-4 border-b border-slate-100 p-6 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between sm:p-7">

                <div>

                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Activity
                    </p>

                    <h2 class="mt-1 text-xl font-black">
                        Recent Transactions
                    </h2>

                </div>


                <div class="flex gap-2">

                    <select
                        id="transactionFilter"
                        class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold outline-none dark:border-slate-700 dark:bg-slate-800">

                        <option value="all">
                            All
                        </option>

                        <option value="income">
                            Income
                        </option>

                        <option value="expense">
                            Expense
                        </option>

                    </select>


                    <button
                        id="mobileAddTransaction"
                        type="button"
                        class="rounded-xl bg-blue-600 px-4 py-2 text-xs font-bold text-white sm:hidden">

                        + Add

                    </button>

                </div>

            </div>


            {{-- Transactions --}}

            <div id="transactionList"
                 class="divide-y divide-slate-100 dark:divide-slate-800">


                @foreach([
                    [
                        'name' => 'Gaji Bulanan',
                        'category' => 'Salary',
                        'date' => '16 Aug 2026',
                        'amount' => '+ Rp 5.000.000',
                        'type' => 'income',
                        'icon' => '💰'
                    ],
                    [
                        'name' => 'Belanja Bulanan',
                        'category' => 'Shopping',
                        'date' => '15 Aug 2026',
                        'amount' => '- Rp 750.000',
                        'type' => 'expense',
                        'icon' => '🛒'
                    ],
                    [
                        'name' => 'Transportasi',
                        'category' => 'Transport',
                        'date' => '14 Aug 2026',
                        'amount' => '- Rp 125.000',
                        'type' => 'expense',
                        'icon' => '🚗'
                    ],
                    [
                        'name' => 'Freelance Project',
                        'category' => 'Freelance',
                        'date' => '12 Aug 2026',
                        'amount' => '+ Rp 1.500.000',
                        'type' => 'income',
                        'icon' => '💻'
                    ],
                    [
                        'name' => 'Coffee & Lunch',
                        'category' => 'Food',
                        'date' => '11 Aug 2026',
                        'amount' => '- Rp 185.000',
                        'type' => 'expense',
                        'icon' => '☕'
                    ]

                ] as $transaction)


                    <div
                        class="transaction-row transaction-item flex items-center gap-4 px-6 py-4 sm:px-7"
                        data-type="{{ $transaction['type'] }}">


                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xl dark:bg-slate-800">
                            {{ $transaction['icon'] }}
                        </div>


                        <div class="min-w-0 flex-1">

                            <p class="truncate text-sm font-bold">
                                {{ $transaction['name'] }}
                            </p>

                            <div class="mt-1 flex items-center gap-2">

                                <span class="text-xs text-slate-400">
                                    {{ $transaction['category'] }}
                                </span>

                                <span class="h-1 w-1 rounded-full bg-slate-300"></span>

                                <span class="text-xs text-slate-400">
                                    {{ $transaction['date'] }}
                                </span>

                            </div>

                        </div>


                        <div class="text-right">

                            <p class="text-sm font-black
                                {{ $transaction['type'] === 'income'
                                    ? 'text-emerald-500'
                                    : 'text-red-500' }}">

                                {{ $transaction['amount'] }}

                            </p>

                            <p class="mt-1 text-[10px] font-semibold text-slate-400">
                                Completed
                            </p>

                        </div>


                        <button
                            type="button"
                            class="hidden h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 sm:flex dark:hover:bg-slate-800">

                            ⋮

                        </button>

                    </div>

                @endforeach

            </div>


            <div class="border-t border-slate-100 p-5 text-center dark:border-slate-800">

                <button
                    id="viewAllTransactions"
                    type="button"
                    class="text-sm font-bold text-blue-600 hover:text-blue-700">

                    View all transactions →

                </button>

            </div>

        </section>


        {{-- =================================================
             FINANCIAL GOAL
        ================================================== --}}

        <section class="mt-6 grid gap-6 md:grid-cols-2">


            {{-- Goal --}}

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                <div class="flex items-start justify-between">

                    <div>

                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Financial Goal
                        </p>

                        <h2 class="mt-1 text-xl font-black">
                            Emergency Fund
                        </h2>

                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl dark:bg-blue-500/10">
                        🎯
                    </div>

                </div>


                <div class="mt-7 flex items-center gap-6">

                    <div class="relative flex h-28 w-28 shrink-0 items-center justify-center rounded-full"
                         style="background: conic-gradient(#2563eb 72%, #e2e8f0 72%);">

                        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-white dark:bg-slate-900">

                            <span class="text-xl font-black">
                                72%
                            </span>

                        </div>

                    </div>


                    <div>

                        <p class="text-2xl font-black">
                            Rp 18.000.000
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            dari target Rp 25.000.000
                        </p>

                        <p class="mt-4 text-xs font-semibold text-blue-600">
                            Rp 7.000.000 remaining
                        </p>

                    </div>

                </div>

            </div>


            {{-- Quick Insight --}}

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

                <div class="flex items-start justify-between">

                    <div>

                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Smart Insight
                        </p>

                        <h2 class="mt-1 text-xl font-black">
                            Financial Health
                        </h2>

                    </div>

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-xl dark:bg-green-500/10">
                        ✨
                    </div>

                </div>


                <div class="mt-7">

                    <div class="flex items-end justify-between">

                        <div>

                            <p class="text-4xl font-black text-emerald-500">
                                84
                            </p>

                            <p class="mt-1 text-xs text-slate-400">
                                Excellent
                            </p>

                        </div>

                        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-600 dark:bg-green-500/10">
                            +6 points
                        </span>

                    </div>


                    <div class="mt-5 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">

                        <div class="h-full w-[84%] rounded-full bg-emerald-500"></div>

                    </div>


                    <p class="mt-5 text-sm leading-6 text-slate-500">
                        Pengeluaran Anda masih dalam batas aman.
                        Pertahankan saving rate di atas 40% untuk
                        mencapai target lebih cepat.
                    </p>

                </div>

            </div>

        </section>


    </section>


</main>


{{-- =========================================================
     ADD TRANSACTION MODAL
========================================================= --}}

<div id="transactionModal"
     class="modal fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/70 p-5 backdrop-blur-sm">


    <div class="modal-content w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl dark:bg-slate-900 sm:p-8">


        <div class="flex items-start justify-between">

            <div>

                <p class="text-xs font-bold uppercase tracking-wider text-blue-600">
                    New Transaction
                </p>

                <h2 class="mt-1 text-2xl font-black">
                    Add Transaction
                </h2>

            </div>


            <button
                id="closeTransactionModal"
                type="button"
                class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-100 text-slate-500 hover:bg-slate-200 dark:bg-slate-800">

                ×

            </button>

        </div>


        <form id="transactionForm"
              class="mt-7 space-y-5">


            {{-- Type --}}

            <div>

                <label class="text-sm font-bold">
                    Transaction Type
                </label>

                <div class="mt-2 grid grid-cols-2 gap-3">

                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="transaction_type"
                            value="income"
                            checked
                            class="peer sr-only">

                        <div class="rounded-xl border border-slate-200 p-3 text-center text-sm font-bold peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-600 dark:border-slate-700 dark:peer-checked:bg-emerald-500/10">

                            Income

                        </div>

                    </label>


                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="transaction_type"
                            value="expense"
                            class="peer sr-only">

                        <div class="rounded-xl border border-slate-200 p-3 text-center text-sm font-bold peer-checked:border-red-500 peer-checked:bg-red-50 peer-checked:text-red-600 dark:border-slate-700 dark:peer-checked:bg-red-500/10">

                            Expense

                        </div>

                    </label>

                </div>

            </div>


            {{-- Name --}}

            <div>

                <label
                    for="transactionName"
                    class="text-sm font-bold">

                    Transaction Name

                </label>

                <input
                    id="transactionName"
                    type="text"
                    required
                    placeholder="Contoh: Gaji Bulanan"
                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-800">

            </div>


            {{-- Amount --}}

            <div>

                <label
                    for="transactionAmount"
                    class="text-sm font-bold">

                    Amount

                </label>

                <div class="relative mt-2">

                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">
                        Rp
                    </span>

                    <input
                        id="transactionAmount"
                        type="number"
                        min="1"
                        required
                        placeholder="0"
                        class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-4 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-800">

                </div>

            </div>


            {{-- Category --}}

            <div>

                <label
                    for="transactionCategory"
                    class="text-sm font-bold">

                    Category

                </label>

                <select
                    id="transactionCategory"
                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-800">

                    <option>
                        Salary
                    </option>

                    <option>
                        Food
                    </option>

                    <option>
                        Shopping
                    </option>

                    <option>
                        Transport
                    </option>

                    <option>
                        Entertainment
                    </option>

                    <option>
                        Freelance
                    </option>

                    <option>
                        Other
                    </option>

                </select>

            </div>


            {{-- Date --}}

            <div>

                <label
                    for="transactionDate"
                    class="text-sm font-bold">

                    Date

                </label>

                <input
                    id="transactionDate"
                    type="date"
                    value="2026-08-16"
                    class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 dark:border-slate-700 dark:bg-slate-800">

            </div>


            <button
                type="submit"
                class="w-full rounded-xl bg-blue-600 py-3.5 font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">

                Save Transaction

            </button>


        </form>

    </div>

</div>


{{-- =========================================================
     TOAST
========================================================= --}}

<div id="toast"
     class="toast fixed bottom-6 left-1/2 z-[150] -translate-x-1/2 rounded-xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white shadow-2xl">

    <span id="toastMessage">
        Success
    </span>

</div>


{{-- =========================================================
     JAVASCRIPT
========================================================= --}}

<script>

    /*
    |--------------------------------------------------------------------------
    | DOM
    |--------------------------------------------------------------------------
    */

    const sidebar =
        document.getElementById('sidebar');

    const sidebarOverlay =
        document.getElementById('sidebarOverlay');

    const menuButton =
        document.getElementById('menuButton');

    const transactionModal =
        document.getElementById('transactionModal');

    const toast =
        document.getElementById('toast');

    let toastTimeout;


    /*
    |--------------------------------------------------------------------------
    | Sidebar Mobile
    |--------------------------------------------------------------------------
    */

    function openSidebar() {

        sidebar.classList.add('open');

        sidebarOverlay.classList.remove('hidden');

        setTimeout(() => {

            sidebarOverlay.classList.remove(
                'opacity-0'
            );

        }, 10);

    }


    function closeSidebar() {

        sidebar.classList.remove('open');

        sidebarOverlay.classList.add(
            'opacity-0'
        );

        setTimeout(() => {

            sidebarOverlay.classList.add(
                'hidden'
            );

        }, 300);

    }


    menuButton.addEventListener(
        'click',
        openSidebar
    );


    sidebarOverlay.addEventListener(
        'click',
        closeSidebar
    );


    document
        .querySelectorAll('#sidebar a')
        .forEach(link => {

            link.addEventListener(
                'click',
                closeSidebar
            );

        });


    /*
    |--------------------------------------------------------------------------
    | Dark Mode
    |--------------------------------------------------------------------------
    */

    const themeToggle =
        document.getElementById('themeToggle');

    const themeIcon =
        document.getElementById('themeIcon');

    const themeText =
        document.getElementById('themeText');


    function updateThemeUI() {

        const dark =
            document.documentElement.classList.contains(
                'dark'
            );


        if (dark) {

            themeIcon.textContent = '☀';

            themeText.textContent = 'Light Mode';

        } else {

            themeIcon.textContent = '☾';

            themeText.textContent = 'Dark Mode';

        }

    }


    themeToggle.addEventListener(
        'click',
        function () {

            document.documentElement.classList.toggle(
                'dark'
            );


            const dark =
                document.documentElement.classList.contains(
                    'dark'
                );


            localStorage.setItem(
                'fintrack-theme',
                dark ? 'dark' : 'light'
            );


            updateThemeUI();

        }
    );


    if (
        localStorage.getItem(
            'fintrack-theme'
        ) === 'dark'
    ) {

        document.documentElement.classList.add(
            'dark'
        );

    }


    updateThemeUI();


    /*
    |--------------------------------------------------------------------------
    | Balance Visibility
    |--------------------------------------------------------------------------
    */

    const toggleBalance =
        document.getElementById('toggleBalance');

    const balanceValue =
        document.getElementById('balanceValue');


    let balanceVisible = true;


    toggleBalance.addEventListener(
        'click',
        function () {

            balanceVisible =
                !balanceVisible;


            balanceValue.textContent =
                balanceVisible
                    ? 'Rp 12.450.000'
                    : '••••••••';


            toggleBalance.textContent =
                balanceVisible
                    ? '👁'
                    : '🙈';

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Chart Animation
    |--------------------------------------------------------------------------
    */

    function animateCharts() {

        document
            .querySelectorAll('.chart-bar')
            .forEach(bar => {

                const height =
                    bar.dataset.height;


                setTimeout(() => {

                    bar.style.height =
                        height;

                }, 150);

            });


        document
            .querySelectorAll('.progress-fill')
            .forEach(progress => {

                const value =
                    progress.dataset.progress;


                setTimeout(() => {

                    progress.style.width =
                        `${value}%`;

                }, 250);

            });

    }


    animateCharts();


    /*
    |--------------------------------------------------------------------------
    | Chart Filter
    |--------------------------------------------------------------------------
    */

    document
        .getElementById('chartFilter')
        .addEventListener(
            'change',
            function () {

                if (this.value === '12') {

                    showToast(
                        'Menampilkan data 12 bulan'
                    );

                } else {

                    showToast(
                        'Menampilkan data 6 bulan'
                    );

                }

            }
        );


    /*
    |--------------------------------------------------------------------------
    | Transaction Filter
    |--------------------------------------------------------------------------
    */

    const transactionFilter =
        document.getElementById(
            'transactionFilter'
        );


    transactionFilter.addEventListener(
        'change',
        function () {

            const selected =
                this.value;


            document
                .querySelectorAll(
                    '.transaction-item'
                )
                .forEach(item => {

                    const type =
                        item.dataset.type;


                    if (
                        selected === 'all' ||
                        selected === type
                    ) {

                        item.classList.remove(
                            'hidden'
                        );

                    } else {

                        item.classList.add(
                            'hidden'
                        );

                    }

                });

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Modal
    |--------------------------------------------------------------------------
    */

    function openTransactionModal() {

        transactionModal.classList.add(
            'show'
        );

        document.body.classList.add(
            'overflow-hidden'
        );

    }


    function closeTransactionModal() {

        transactionModal.classList.remove(
            'show'
        );

        document.body.classList.remove(
            'overflow-hidden'
        );

    }


    document
        .getElementById(
            'openTransactionModal'
        )
        .addEventListener(
            'click',
            openTransactionModal
        );


    document
        .getElementById(
            'mobileAddTransaction'
        )
        .addEventListener(
            'click',
            openTransactionModal
        );


    document
        .getElementById(
            'closeTransactionModal'
        )
        .addEventListener(
            'click',
            closeTransactionModal
        );


    transactionModal.addEventListener(
        'click',
        function (event) {

            if (
                event.target ===
                transactionModal
            ) {

                closeTransactionModal();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Toast
    |--------------------------------------------------------------------------
    */

    function showToast(message) {

        document
            .getElementById(
                'toastMessage'
            )
            .textContent =
            message;


        toast.classList.add('show');


        clearTimeout(toastTimeout);


        toastTimeout =
            setTimeout(
                function () {

                    toast.classList.remove(
                        'show'
                    );

                },
                2500
            );

    }


    /*
    |--------------------------------------------------------------------------
    | Add Transaction
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'transactionForm'
        )
        .addEventListener(
            'submit',
            function (event) {

                event.preventDefault();


                const name =
                    document
                        .getElementById(
                            'transactionName'
                        )
                        .value
                        .trim();


                const amount =
                    parseInt(
                        document
                            .getElementById(
                                'transactionAmount'
                            )
                            .value
                    );


                const category =
                    document
                        .getElementById(
                            'transactionCategory'
                        )
                        .value;


                const date =
                    document
                        .getElementById(
                            'transactionDate'
                        )
                        .value;


                const type =
                    document
                        .querySelector(
                            'input[name="transaction_type"]:checked'
                        )
                        .value;


                if (
                    !name ||
                    !amount ||
                    amount <= 0
                ) {

                    showToast(
                        'Lengkapi data transaksi terlebih dahulu.'
                    );

                    return;

                }


                const formattedAmount =
                    new Intl.NumberFormat(
                        'id-ID'
                    ).format(amount);


                const dateObject =
                    new Date(date);


                const formattedDate =
                    dateObject.toLocaleDateString(
                        'id-ID',
                        {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        }
                    );


                const icon =
                    type === 'income'
                        ? '💰'
                        : '💸';


                const amountText =
                    type === 'income'
                        ? `+ Rp ${formattedAmount}`
                        : `- Rp ${formattedAmount}`;


                const amountClass =
                    type === 'income'
                        ? 'text-emerald-500'
                        : 'text-red-500';


                const transaction =
                    document.createElement('div');


                transaction.className =
                    'transaction-row transaction-item flex items-center gap-4 px-6 py-4 sm:px-7';


                transaction.dataset.type =
                    type;


                transaction.innerHTML = `

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xl dark:bg-slate-800">

                        ${icon}

                    </div>


                    <div class="min-w-0 flex-1">

                        <p class="truncate text-sm font-bold">

                            ${name}

                        </p>

                        <div class="mt-1 flex items-center gap-2">

                            <span class="text-xs text-slate-400">

                                ${category}

                            </span>

                            <span class="h-1 w-1 rounded-full bg-slate-300"></span>

                            <span class="text-xs text-slate-400">

                                ${formattedDate}

                            </span>

                        </div>

                    </div>


                    <div class="text-right">

                        <p class="text-sm font-black ${amountClass}">

                            ${amountText}

                        </p>

                        <p class="mt-1 text-[10px] font-semibold text-slate-400">

                            Completed

                        </p>

                    </div>

                `;


                const transactionList =
                    document.getElementById(
                        'transactionList'
                    );


                transactionList.prepend(
                    transaction
                );


                closeTransactionModal();


                this.reset();


                showToast(
                    'Transaction berhasil ditambahkan.'
                );

            }
        );


    /*
    |--------------------------------------------------------------------------
    | View All
    |--------------------------------------------------------------------------
    */

    document
        .getElementById(
            'viewAllTransactions'
        )
        .addEventListener(
            'click',
            function () {

                showToast(
                    'Menampilkan seluruh transaksi...'
                );

            }
        );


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

                closeTransactionModal();

                closeSidebar();

            }

        }
    );


</script>


</body>

</html>
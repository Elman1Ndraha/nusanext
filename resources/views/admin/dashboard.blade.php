@extends('components.admin-layout')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

    <div class="mb-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-xl font-semibold text-slate-800">Alur CMS</h2>
        <div class="flex flex-col items-center gap-3 md:flex-row md:justify-center">
            <div class="w-full rounded-xl border border-slate-200 bg-slate-900 px-4 py-3 text-center text-sm font-semibold text-white shadow-sm md:w-40">
                ADMIN
            </div>
            <div class="text-2xl text-slate-400">↓</div>
            <div class="w-full rounded-xl border border-slate-200 bg-blue-600 px-4 py-3 text-center text-sm font-semibold text-white shadow-sm md:w-48">
                Admin Dashboard
            </div>
            <div class="text-2xl text-slate-400">↓</div>
            <div class="w-full rounded-xl border border-slate-200 bg-teal-600 px-4 py-3 text-center text-sm font-semibold text-white shadow-sm md:w-40">
                MySQL
            </div>
            <div class="text-2xl text-slate-400">↓</div>
            <div class="w-full rounded-xl border border-slate-200 bg-emerald-600 px-4 py-3 text-center text-sm font-semibold text-white shadow-sm md:w-48">
                Website Publik
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-sm font-semibold text-slate-500">Total Konten Katalog</h2>
            <p class="mt-2 text-3xl font-bold text-blue-600">{{ $data['showcase_items'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-sm font-semibold text-slate-500">Pesan Konsultasi</h2>
            <p class="mt-2 text-3xl font-bold text-green-600">{{ $data['consultations'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-sm font-semibold text-slate-500">Pesan Baru</h2>
            <p class="mt-2 text-3xl font-bold text-red-600">{{ $data['unread_consultations'] }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-sm font-semibold text-slate-500">Admin</h2>
            <p class="mt-2 text-3xl font-bold text-slate-800">{{ $data['admin_users'] }}</p>
        </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-4">
        <a href="{{ route('admin.pages.index') }}" class="bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-4 rounded">
            Kelola Konten Halaman
        </a>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                Logout
            </button>
        </form>
        <a href="{{ route('home') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Kembali ke Halaman Utama
        </a>
        <a href="{{ route('admin.consultations.index') }}" class="rounded bg-green-600 px-4 py-2 font-bold text-white hover:bg-green-700">
            Pesan / Konsultasi Masuk
        </a>
    </div>

    <section class="mt-10">
        <h2 class="mb-4 text-xl font-bold text-slate-900">Kelola Konten</h2>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($contentTypes as $type => $label)
                <a href="{{ route('admin.showcase.index', $type) }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="font-semibold text-slate-900">{{ $label }}</span>
                    <span class="mt-2 block text-sm text-slate-500">Kelola konten →</span>
                </a>
            @endforeach
        </div>
        <p class="mt-5 text-sm text-slate-600">Nomor WhatsApp checkout dan informasi kontak dapat diperbarui melalui <a href="{{ route('admin.pages.index') }}" class="font-semibold text-red-700 hover:underline">Kelola Konten Halaman</a>.</p>
    </section>
</div>
@endsection
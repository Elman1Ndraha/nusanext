@extends('components.layout')

@section('title', 'Hubungi Nusanext — Konsultasi Proyek')
@section('meta_description', 'Hubungi Nusanext untuk konsultasi pembuatan website, aplikasi web, sistem informasi, maintenance, dan kebutuhan digital bisnis Anda.')

@section('content')
@php
    use App\Services\PageContentManager;
    $number = preg_replace('/\D+/', '', PageContentManager::get('home', 'whatsapp_number', '+62895321348641'));
    $formattedNumber = PageContentManager::get('home', 'whatsapp_number', '+62 895-3213-48641');
@endphp

<section class="nx-page-intro bg-[#f9fafb]">
    <div class="nx-container py-14 sm:py-20">
        <span class="nx-kicker">Konsultasi proyek</span>
        <h1 class="mt-5 max-w-3xl text-4xl font-extrabold leading-tight tracking-[-.065em] text-[#990000] sm:text-5xl">Hubungi Kami</h1>
        <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">Punya ide proyek atau butuh solusi digital? Diskusikan dengan tim kami sekarang.</p>
    </div>
</section>

<section class="nx-section">
    <div class="nx-container grid items-start gap-8 lg:grid-cols-[.9fr_1.1fr] lg:gap-12">
        <div>
            <div class="nx-section-heading">
                <span class="nx-kicker">Kami siap membantu</span>
                <h2 class="text-3xl">Mari mulai percakapan.</h2>
                <p>Ceritakan sedikit tentang kebutuhan Anda. Tim kami akan membantu menentukan langkah yang tepat.</p>
            </div>

            <div class="space-y-3">
                <a href="https://wa.me/{{ $number }}?text={{ rawurlencode('Halo Nusanext, saya ingin konsultasi cepat.') }}" target="_blank" rel="noopener noreferrer" class="nx-contact-row">
                    <span class="nx-contact-icon is-green"><svg class="h-5 w-5" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M16 .4C7.2.4.4 7.2.4 16c0 2.8.7 5.4 2 7.7L0 32l8.5-2.3c2.2 1.2 4.7 1.9 7.5 1.9 8.8 0 15.6-6.8 15.6-15.6S24.8.4 16 .4zm0 28.5c-2.4 0-4.6-.6-6.6-1.7l-.5-.3-5 1.3 1.3-4.9-.3-.5c-1.2-2-1.8-4.3-1.8-6.8 0-7.2 5.8-13 13-13s13 5.8 13 13-5.8 13-13 13z"/></svg></span>
                    <span class="min-w-0 flex-1"><span class="block text-xs font-semibold text-slate-500">WhatsApp</span><strong class="mt-1 block truncate text-sm text-slate-900">{{ $formattedNumber }}</strong></span>
                    <span class="text-xs font-bold text-[#00a653]">Konsultasi cepat ↗</span>
                </a>
                <a href="mailto:nusanext@gmail.com" class="nx-contact-row">
                    <span class="nx-contact-icon"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6.75A1.75 1.75 0 014.75 5h14.5A1.75 1.75 0 0121 6.75v10.5A1.75 1.75 0 0119.25 19H4.75A1.75 1.75 0 013 17.25V6.75zM4 7l8 6 8-6"/></svg></span>
                    <span class="min-w-0 flex-1"><span class="block text-xs font-semibold text-slate-500">Email</span><strong class="mt-1 block text-sm text-slate-900">nusanext@gmail.com</strong></span>
                    <span class="text-slate-300">↗</span>
                </a>
                <div class="nx-contact-row">
                    <span class="nx-contact-icon"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.2 7-12a7 7 0 10-14 0c0 6.8 7 12 7 12z"/><circle cx="12" cy="9" r="2.25"/></svg></span>
                    <span class="min-w-0 flex-1"><span class="block text-xs font-semibold text-slate-500">{{ PageContentManager::get('contact', 'contact_location_title') }}</span><strong class="mt-1 block text-sm leading-6 text-slate-900">{{ PageContentManager::get('contact', 'contact_location_text') }}</strong></span>
                </div>
                <div class="nx-contact-row">
                    <span class="nx-contact-icon"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg></span>
                    <span class="min-w-0 flex-1"><span class="block text-xs font-semibold text-slate-500">Jam kerja</span><strong class="mt-1 block text-sm text-slate-900">Senin – Jumat, 09.00 – 18.00 WIB</strong></span>
                </div>
            </div>

            <div class="mt-5 rounded-2xl bg-[#effaf4] p-5 sm:p-6">
                <p class="font-bold text-slate-900">Konsultasi langsung via WhatsApp</p>
                <p class="mt-2 text-sm leading-6 text-slate-600">Pilih jalur cepat untuk bertanya atau menjadwalkan diskusi dengan tim kami.</p>
                <a href="https://wa.me/{{ $number }}?text={{ rawurlencode('Halo Nusanext, saya ingin menjadwalkan konsultasi.') }}" target="_blank" rel="noopener noreferrer" class="nx-button nx-button-green mt-4 w-full">
                    <svg class="h-5 w-5" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M16 .4C7.2.4.4 7.2.4 16c0 2.8.7 5.4 2 7.7L0 32l8.5-2.3c2.2 1.2 4.7 1.9 7.5 1.9 8.8 0 15.6-6.8 15.6-15.6S24.8.4 16 .4zm0 28.5c-2.4 0-4.6-.6-6.6-1.7l-.5-.3-5 1.3 1.3-4.9-.3-.5c-1.2-2-1.8-4.3-1.8-6.8 0-7.2 5.8-13 13-13s13 5.8 13 13-5.8 13-13 13z"/></svg>
                    WhatsApp Kami
                </a>
            </div>
        </div>

        <div class="nx-contact-form-card">
            <div class="mb-7">
                <span class="nx-kicker">Mulai konsultasi</span>
                <h2 class="mt-3 text-2xl font-extrabold tracking-[-.045em] text-slate-900 sm:text-3xl">Kirim Pesan / Permintaan Konsultasi</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Isi formulir singkat ini. Pesan akan tersimpan dan Anda dapat melanjutkan percakapan di WhatsApp.</p>
            </div>

            @if($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                    <p class="mb-1 font-bold">Mohon periksa kembali:</p>
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <form class="space-y-5" action="{{ route('contact.submit') }}" method="POST">
                @csrf
                <div>
                    <label for="name" class="nx-form-label">Nama Lengkap <span aria-hidden="true">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" class="nx-input" placeholder="Nama Anda">
                </div>
                <div>
                    <label for="phone" class="nx-form-label">Nomor WhatsApp (Aktif) <span aria-hidden="true">*</span></label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required maxlength="40" autocomplete="tel" class="nx-input" placeholder="+62 812 3456 7890">
                </div>
                <div>
                    <label for="subject" class="nx-form-label">Jenis Kebutuhan <span aria-hidden="true">*</span></label>
                    <select id="subject" name="subject" required class="nx-input">
                        <option value="" disabled @selected(old('subject') === null)>Pilih kebutuhan Anda</option>
                        @foreach(['Pembuatan Website', 'Sistem Informasi', 'Aplikasi Web', 'E-Commerce', 'Maintenance Website', 'Produk Digital', 'Konsultasi IT', 'Lainnya'] as $need)
                            <option value="{{ $need }}" @selected(old('subject') === $need)>{{ $need }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="message" class="nx-form-label">Deskripsi Kebutuhan / Pesan <span aria-hidden="true">*</span></label>
                    <textarea id="message" name="message" rows="5" required maxlength="3000" class="nx-input min-h-32 resize-y" placeholder="Ceritakan kebutuhan, target, atau pertanyaan Anda...">{{ old('message') }}</textarea>
                </div>
                <button type="submit" class="nx-button nx-button-green w-full">
                    <svg class="h-5 w-5" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M16 .4C7.2.4.4 7.2.4 16c0 2.8.7 5.4 2 7.7L0 32l8.5-2.3c2.2 1.2 4.7 1.9 7.5 1.9 8.8 0 15.6-6.8 15.6-15.6S24.8.4 16 .4zm0 28.5c-2.4 0-4.6-.6-6.6-1.7l-.5-.3-5 1.3 1.3-4.9-.3-.5c-1.2-2-1.8-4.3-1.8-6.8 0-7.2 5.8-13 13-13s13 5.8 13 13-5.8 13-13 13z"/></svg>
                    Kirim via WhatsApp
                </button>
                <p class="text-center text-xs text-slate-400">Kirim & lanjutkan percakapan dengan tim kami di WhatsApp.</p>
            </form>
        </div>
    </div>
</section>
@endsection

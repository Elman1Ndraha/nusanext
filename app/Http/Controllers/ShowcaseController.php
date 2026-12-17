<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Services\PageContentManager;
use App\Services\ShowcaseCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShowcaseController extends Controller
{
    public function services(): View
    {
        return view('pages.showcase', [
            'title' => 'Layanan Kami',
            'eyebrow' => 'LAYANAN NUSANEXT',
            'description' => 'Solusi teknologi dan pengembangan sistem profesional untuk kebutuhan bisnis Anda.',
            'items' => ShowcaseCatalog::items('service'),
            'kind' => 'layanan',
        ]);
    }

    public function catalog(): View
    {
        return view('pages.showcase', [
            'title' => 'Katalog Website Siap Pakai',
            'eyebrow' => 'PILIHAN WEBSITE',
            'description' => 'Pilih template dan sistem siap pakai sesuai bidang bisnis Anda. Cepat, profesional, dan siap dikembangkan.',
            'items' => ShowcaseCatalog::items('website'),
            'kind' => 'katalog website',
        ]);
    }

    public function tutorials(): View
    {
        return view('pages.showcase', [
            'title' => 'Tutorial & Artikel Pemrograman',
            'eyebrow' => 'BELAJAR GRATIS',
            'description' => 'Belajar coding gratis dengan panduan praktis berbasis teks, dari dasar hingga topik lanjutan.',
            'items' => ShowcaseCatalog::items('tutorial'),
            'kind' => 'tutorial gratis',
            'isFree' => true,
            'contentType' => 'tutorial',
        ]);
    }

    public function products(): View
    {
        return view('pages.showcase', [
            'title' => 'Produk Digital Siap Pakai',
            'eyebrow' => 'PRODUK DIGITAL NUSANEXT',
            'description' => 'Perangkat digital praktis untuk mempercepat pekerjaan dan pengembangan proyek Anda.',
            'items' => ShowcaseCatalog::items('product'),
            'kind' => 'produk digital',
        ]);
    }

    public function blog(): View
    {
        return view('pages.showcase', [
            'title' => 'Artikel & Blog',
            'eyebrow' => 'WAWASAN DIGITAL',
            'description' => 'Artikel teknologi, tips pengembangan website, dan studi kasus proyek.',
            'items' => ShowcaseCatalog::items('article'),
            'kind' => 'artikel',
            'isFree' => true,
            'contentType' => 'article',
        ]);
    }

    public function read(string $type, string $slug): View
    {
        abort_unless(in_array($type, ['tutorial', 'article'], true), 404);
        $item = \App\Models\ShowcaseItem::query()
            ->where('type', $type)
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();

        if (!$item) {
            $item = collect(ShowcaseCatalog::defaults()[$type] ?? [])->firstWhere('slug', $slug);
        }

        abort_unless($item, 404);

        return view('pages.read', [
            'item' => $item,
            'type' => $type,
        ]);
    }

    public function submitConsultation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:3000'],
        ]);
        $validated['email'] = $validated['email'] ?? null;

        Consultation::create($validated);

        $number = preg_replace('/\D+/', '', PageContentManager::get('home', 'whatsapp_number', '+62895321348641'));
        $message = implode("\n", [
            'Halo Nusanext, saya ingin konsultasi.',
            'Nama: ' . $validated['name'],
            'Email: ' . ($validated['email'] ?: '-'),
            'Telepon: ' . ($validated['phone'] ?: '-'),
            'Topik: ' . $validated['subject'],
            'Pesan: ' . $validated['message'],
        ]);

        return redirect()->away('https://wa.me/' . $number . '?text=' . rawurlencode($message));
    }
}

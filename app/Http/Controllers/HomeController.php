<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page
     * 🏠 Route: GET / -> Halaman utama dengan hero section
     */
    public function index(): View
    {
        return view('pages.home');
    }

    /**
     * Display the about page
     * 📖 Route: GET /about -> Halaman tentang kami dengan informasi perusahaan
     */
    public function about(): View
    {
        return view('pages.about');
    }

    /**
     * Display the portfolio project gallery
     * 🎨 Route: GET /portfolio -> Daftar project
     */
    public function portfolio(): View
    {
        return view('pages.portofolio.index');
    }

    /**
     * Display a portfolio detail page from resources/views/pages/portofolio
     */
    public function portfolioDetail(string $slug): View
    {
        $managedProject = \Illuminate\Support\Facades\Schema::hasTable('showcase_items')
            ? \App\Models\ShowcaseItem::query()
            ->where('type', 'portfolio')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first()
            : null;

        if ($managedProject) {
            return view('pages.portfolio-detail', ['project' => $managedProject]);
        }

        $viewName = 'pages.portofolio.' . $slug;

        if (!view()->exists($viewName)) {
            abort(404, 'Portfolio not found.');
        }

        return view($viewName);
    }

    /**
     * Display the testimonial page
     * 💬 Route: GET /testimonial -> Halaman testimonial dari user/klien
     */
    public function testimonial(): View
    {
        return view('pages.testimonial');
    }

    /**
     * Display the contact page
     * ✉️ Route: GET /contact -> Halaman kontak dengan form dan informasi kontak
    */
    public function contact(): View
    {
        return view('pages.contact');
    }

    public function login(): View
    {
        return view('index', ['section' => 'login']);
    }
    }
    
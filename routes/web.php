<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // Import HomeController
use App\Http\Controllers\AdminController; // Import AdminController
use App\Http\Controllers\AdminPageController; // Import AdminPageController
use App\Http\Controllers\AuthController; // Import AuthController
use App\Http\Controllers\BootcampController; // Import BootcampController
use App\Http\Controllers\CourseController; // Import CourseController
use App\Http\Controllers\ShowcaseController;
use App\Http\Controllers\AdminShowcaseController;
use App\Http\Controllers\SeoController;

// Halaman-halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/portfolio', [HomeController::class, 'portfolio'])->name('portfolio');
Route::get('/portofolio', [HomeController::class, 'portfolio'])->name('portofolio');
Route::get('/portfolio/{slug}', [HomeController::class, 'portfolioDetail'])->name('portfolio.detail');
Route::get('/portofolio/{slug}', [HomeController::class, 'portfolioDetail'])->name('portofolio.detail');
Route::get('/program/index', [CourseController::class, 'index'])->name('index');
Route::get('/program/bootcamp', [BootcampController::class, 'index'])->name('bootcamp');
Route::get('/testimonial', [HomeController::class, 'testimonial'])->name('testimonial');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/services', [ShowcaseController::class, 'services'])->name('services');
Route::get('/catalog', [ShowcaseController::class, 'catalog'])->name('catalog');
Route::get('/tutorials', [ShowcaseController::class, 'tutorials'])->name('tutorials');
Route::get('/products', [ShowcaseController::class, 'products'])->name('products');
Route::get('/blog', [ShowcaseController::class, 'blog'])->name('blog');
Route::get('/read/{type}/{slug}', [ShowcaseController::class, 'read'])->name('content.read');
Route::post('/contact', [ShowcaseController::class, 'submitConsultation'])->name('contact.submit');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');


// Routes untuk autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login'); // Form login
Route::post('/login', [AuthController::class, 'login'])->name('login.post'); // Proses login
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); // Logout

// Routes untuk admin panel, dilindungi middleware admin
Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard'); // Route untuk dashboard admin
    Route::get('/admin/pages', [AdminPageController::class, 'index'])->name('admin.pages.index');
    Route::get('/admin/pages/{page}/edit', [AdminPageController::class, 'edit'])->name('admin.pages.edit');
    Route::post('/admin/pages/{page}', [AdminPageController::class, 'update'])->name('admin.pages.update');
    Route::get('/admin/showcase/{type}', [AdminShowcaseController::class, 'index'])->name('admin.showcase.index');
    Route::get('/admin/showcase/{type}/create', [AdminShowcaseController::class, 'create'])->name('admin.showcase.create');
    Route::post('/admin/showcase/{type}', [AdminShowcaseController::class, 'store'])->name('admin.showcase.store');
    Route::get('/admin/showcase/{type}/{item}/edit', [AdminShowcaseController::class, 'edit'])->name('admin.showcase.edit');
    Route::put('/admin/showcase/{type}/{item}', [AdminShowcaseController::class, 'update'])->name('admin.showcase.update');
    Route::delete('/admin/showcase/{type}/{item}', [AdminShowcaseController::class, 'destroy'])->name('admin.showcase.destroy');
    Route::get('/admin/consultations', [AdminShowcaseController::class, 'consultations'])->name('admin.consultations.index');
    Route::patch('/admin/consultations/{consultation}', [AdminShowcaseController::class, 'updateConsultation'])->name('admin.consultations.update');
});

// Jika ingin handle contact form di backend:
// Route::post('/contact', 'ContactController@store')->name('contact.store');
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    /**
     * Menampilkan dashboard admin.
     */
    public function dashboard()
    {
        $data = [
            'total_users' => $this->getUserCount(),
            'admin_users' => $this->getAdminCount(),
            'showcase_items' => Schema::hasTable('showcase_items') ? \App\Models\ShowcaseItem::count() : 0,
            'consultations' => Schema::hasTable('consultations') ? \App\Models\Consultation::count() : 0,
            'unread_consultations' => Schema::hasTable('consultations') ? \App\Models\Consultation::where('status', 'baru')->count() : 0,
        ];

        return view('admin.dashboard', [
            'data' => $data,
            'contentTypes' => [
                'service' => 'Layanan',
                'website' => 'Katalog Website',
                'portfolio' => 'Portofolio',
                'tutorial' => 'Tutorial Gratis',
                'article' => 'Artikel / Blog',
                'product' => 'Produk Digital',
                'testimonial' => 'Testimoni',
            ],
        ]);
    }

    protected function getUserCount(): int
    {
        return Schema::hasTable('users') ? (int) \App\Models\User::count() : 0;
    }

    protected function getAdminCount(): int
    {
        return Schema::hasColumn('users', 'role') ? (int) \App\Models\User::where('role', 'admin')->count() : 0;
    }
}

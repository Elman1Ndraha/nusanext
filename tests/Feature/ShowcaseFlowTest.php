<?php

namespace Tests\Feature;

use App\Models\Consultation;
use App\Models\ShowcaseItem;
use App\Models\User;
use Database\Seeders\ShowcaseItemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ShowcaseFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_showcase_pages_offer_whatsapp_order_details(): void
    {
        $servicePage = $this->get('/services');
        $servicePage
            ->assertOk()
            ->assertSeeText('Jasa Pembuatan Website')
            ->assertSeeText('Pesan via WhatsApp');
        $this->assertStringContainsString('Estimasi%20harga', $servicePage->getContent());

        $this->get('/catalog')
            ->assertOk()
            ->assertSeeText('Company Profile')
            ->assertSeeText('Custom Website')
            ->assertSeeText('Teknologi:');
    }

    public function test_main_pages_render_the_new_brand_layout_and_editorial_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Selamat Datang di Nusanext')
            ->assertSeeText('Inovasi Digital')
            ->assertSeeText('Layanan Unggulan')
            ->assertSeeText('WhatsApp Kami')
            ->assertSee('logon.png', false)
            ->assertSee('bg-tech-grid', false)
            ->assertSee('ai-glass-card', false)
            ->assertSee('data-whatsapp-message', false);

        $this->get('/about')->assertOk()->assertSeeText('Tim di balik Nusanext');
        $this->get('/tutorials')
            ->assertOk()
            ->assertSeeText('Tutorial & Artikel Pemrograman')
            ->assertSeeText('Panduan Lengkap Membuat Website Portfolio');
        $this->get('/products')->assertOk()->assertSeeText('Source Code Sistem Kasir (POS) Laravel');
        $this->get('/blog')->assertOk()->assertSeeText('Artikel & Blog');
        $this->get('/contact')
            ->assertOk()
            ->assertSeeText('Nomor WhatsApp (Aktif)')
            ->assertSeeText('Kirim via WhatsApp');
    }

    public function test_consultation_is_saved_and_redirects_to_whatsapp(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Dina',
            'phone' => '08123456789',
            'subject' => 'Website baru',
            'message' => 'Saya ingin konsultasi website.',
        ]);

        $response->assertRedirect();
        $this->assertStringContainsString('https://wa.me/', $response->headers->get('Location'));
        $this->assertDatabaseHas('consultations', [
            'name' => 'Dina',
            'subject' => 'Website baru',
            'status' => 'baru',
            'email' => null,
        ]);
    }

    public function test_free_tutorial_has_a_readable_text_detail(): void
    {
        $this->get('/read/tutorial/panduan-membuat-website-untuk-pemula')
            ->assertOk()
            ->assertSeeText('Panduan teks gratis')
            ->assertSeeText('Siapkan teks, foto, alamat, dan informasi layanan')
            ->assertSeeText('Konsultasi gratis');
    }

    public function test_showcase_seeder_refreshes_untouched_defaults_and_preserves_admin_edits(): void
    {
        $untouched = ShowcaseItem::create([
            'type' => 'website',
            'title' => 'Company Profile',
            'slug' => 'company-profile',
            'category' => 'Katalog Website',
            'description' => 'Konten awal lama.',
            'features' => [],
            'technologies' => [],
            'is_published' => true,
        ]);
        DB::table('showcase_items')->where('id', $untouched->id)->update([
            'updated_at' => $untouched->created_at,
        ]);

        $edited = ShowcaseItem::create([
            'type' => 'website',
            'title' => 'E-Commerce',
            'slug' => 'e-commerce',
            'category' => 'Katalog Website',
            'description' => 'Deskripsi khusus admin.',
            'features' => [],
            'technologies' => [],
            'is_published' => true,
        ]);
        DB::table('showcase_items')->where('id', $edited->id)->update([
            'updated_at' => $edited->created_at->copy()->addMinute(),
        ]);

        $this->seed(ShowcaseItemSeeder::class);

        $this->assertDatabaseHas('showcase_items', [
            'slug' => 'company-profile',
            'title' => 'Company Profile Modern',
            'description' => 'Website profil perusahaan modern dengan halaman layanan, profil, dan kontak.',
        ]);
        $untouched->refresh();
        $this->assertTrue($untouched->created_at->equalTo($untouched->updated_at));
        $newDefault = ShowcaseItem::query()->where('slug', 'template-dashboard')->firstOrFail();
        $this->assertTrue($newDefault->created_at->equalTo($newDefault->updated_at));
        $this->assertDatabaseHas('showcase_items', [
            'slug' => 'e-commerce',
            'title' => 'E-Commerce',
            'description' => 'Deskripsi khusus admin.',
        ]);
    }

    public function test_admin_can_create_published_product_and_showcase_it_publicly(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post('/admin/showcase/product', [
            'title' => 'Template Invoice',
            'category' => 'Template',
            'description' => 'Template invoice digital.',
            'body' => '',
            'price' => 'Rp 25.000',
            'features' => "Siap pakai\nMudah diedit",
            'technologies' => 'HTML, CSS',
            'is_published' => '1',
            'sort_order' => '0',
        ])->assertRedirect(route('admin.showcase.index', 'product'));

        $this->assertDatabaseHas('showcase_items', [
            'title' => 'Template Invoice',
            'type' => 'product',
            'is_published' => true,
        ]);

        $this->get('/products')->assertOk()->assertSeeText('Template Invoice');
    }
}

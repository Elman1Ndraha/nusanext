<?php

namespace Tests\Feature;

use App\Models\ShowcaseItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_search_metadata_and_optional_google_verification(): void
    {
        config(['seo.google_site_verification' => 'google-verification-token']);

        $this->get('/')
            ->assertOk()
            ->assertSee('<meta name="description"', false)
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('name="google-site-verification" content="google-verification-token"', false);

        $this->get('/login')
            ->assertOk()
            ->assertSee('name="robots" content="noindex, nofollow"', false);
    }

    public function test_robots_and_sitemap_list_public_pages_and_published_content(): void
    {
        ShowcaseItem::create([
            'type' => 'tutorial',
            'title' => 'SEO Tutorial',
            'slug' => 'seo-tutorial',
            'category' => 'SEO',
            'description' => 'Panduan SEO untuk website.',
            'is_published' => true,
        ]);
        ShowcaseItem::create([
            'type' => 'article',
            'title' => 'Draft Article',
            'slug' => 'draft-article',
            'category' => 'SEO',
            'description' => 'Konten yang belum dipublikasikan.',
            'is_published' => false,
        ]);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('User-agent: *')
            ->assertSee('Disallow: /admin/')
            ->assertSee('Sitemap: ' . route('sitemap'));

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('content-type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false)
            ->assertSee(route('home'), false)
            ->assertSee(route('portfolio.detail', ['slug' => 'porto-1']), false)
            ->assertSee(route('content.read', ['type' => 'tutorial', 'slug' => 'seo-tutorial']), false)
            ->assertDontSee('draft-article');
    }
}

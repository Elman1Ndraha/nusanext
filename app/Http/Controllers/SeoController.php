<?php

namespace App\Http\Controllers;

use App\Models\ShowcaseItem;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;

class SeoController extends Controller
{
    public function robots(): Response
    {
        return response()
            ->view('seo.robots', ['sitemapUrl' => $this->canonicalLocation(route('sitemap'))])
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        $urls = collect([
            route('home'),
            route('about'),
            route('services'),
            route('catalog'),
            route('portfolio'),
            route('tutorials'),
            route('products'),
            route('blog'),
            route('testimonial'),
            route('contact'),
        ])->map(fn (string $route) => [
            'location' => $this->canonicalLocation($route),
            'lastmod' => null,
        ]);

        foreach (glob(resource_path('views/pages/portofolio/porto-*.blade.php')) ?: [] as $viewPath) {
            $slug = pathinfo($viewPath, PATHINFO_FILENAME);
            $urls->push([
                'location' => $this->canonicalLocation(route('portfolio.detail', ['slug' => $slug])),
                'lastmod' => null,
            ]);
        }

        if (Schema::hasTable('showcase_items')) {
            $items = ShowcaseItem::query()
                ->whereIn('type', ['portfolio', 'tutorial', 'article'])
                ->published()
                ->get(['type', 'slug', 'updated_at']);

            foreach ($items as $item) {
                $location = $item->type === 'portfolio'
                    ? route('portfolio.detail', ['slug' => $item->slug])
                    : route('content.read', ['type' => $item->type, 'slug' => $item->slug]);

                $urls->push([
                    'location' => $this->canonicalLocation($location),
                    'lastmod' => $item->updated_at,
                ]);
            }
        }

        return response()
            ->view('seo.sitemap', ['urls' => $urls->unique('location')->values()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function canonicalLocation(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH) ?: '/';

        return rtrim(config('app.url'), '/') . '/' . ltrim($path, '/');
    }
}

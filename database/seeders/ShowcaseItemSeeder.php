<?php

namespace Database\Seeders;

use App\Models\ShowcaseItem;
use App\Services\ShowcaseCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShowcaseItemSeeder extends Seeder
{
    public function run(): void
    {
        foreach (ShowcaseCatalog::defaults() as $type => $items) {
            foreach ($items as $order => $item) {
                $slug = $item['slug'] ?? Str::slug($item['title']);
                $showcaseItem = ShowcaseItem::firstOrNew(['slug' => $slug]);

                if ($showcaseItem->exists && ! $showcaseItem->created_at?->equalTo($showcaseItem->updated_at)) {
                    continue;
                }

                $showcaseItem->fill([
                    'type' => $type,
                    'title' => $item['title'],
                    'category' => $item['category'] ?? null,
                    'description' => $item['description'],
                    'body' => $item['body'] ?? null,
                    'price' => $item['price'] ?? null,
                    'features' => $item['features'] ?? [],
                    'technologies' => $item['technologies'] ?? [],
                    'read_minutes' => $item['read_minutes'] ?? null,
                    'demo_url' => $item['demo_url'] ?? null,
                    'image_url' => $item['image_url'] ?? null,
                    'is_published' => true,
                    'sort_order' => $order,
                ]);

                if (! $showcaseItem->exists) {
                    $showcaseItem->setCreatedAt(now());
                    $showcaseItem->setUpdatedAt($showcaseItem->created_at);
                }

                ShowcaseItem::withoutTimestamps(fn () => $showcaseItem->save());
            }
        }
    }
}

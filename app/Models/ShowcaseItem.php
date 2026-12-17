<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ShowcaseItem extends Model
{
    protected $fillable = [
        'type',
        'title',
        'slug',
        'category',
        'description',
        'body',
        'price',
        'features',
        'technologies',
        'read_minutes',
        'demo_url',
        'image_url',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'technologies' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('title');
    }
}

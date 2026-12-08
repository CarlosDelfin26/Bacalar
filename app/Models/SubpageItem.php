<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubpageItem extends Model
{
    protected $fillable = [
        'page_slug',
        'collection_key',
        'slug',
        'title',
        'subtitle',
        'category',
        'description',
        'image_path',
        'link_url',
        'meta',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}

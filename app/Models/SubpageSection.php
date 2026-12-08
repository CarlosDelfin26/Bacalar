<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubpageSection extends Model
{
    protected $fillable = [
        'page_slug',
        'section_slug',
        'name',
        'eyebrow',
        'title',
        'subtitle',
        'content',
        'is_visible',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}

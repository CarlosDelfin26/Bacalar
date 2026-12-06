<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Monument extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'kicker',
        'summary',
        'image_path',
        'modal_id',
        'modal_content',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'modal_content' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}


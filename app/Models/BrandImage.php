<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrandImage extends Model
{
    protected $fillable = [
        'brand_image',
        'status'
    ];

    protected $casts = [
        'brand_image' => 'array',
    ];
}

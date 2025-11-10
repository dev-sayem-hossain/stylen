<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = ['product_id', 'featured_image', 'gallery_image'];
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    protected $casts = [
        'gallery_image' => 'array',
    ];
}

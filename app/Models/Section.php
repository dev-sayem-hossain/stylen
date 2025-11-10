<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = [
        "title",
        "banner1",
        "banner2",
        "position",
        "image_position",
        "status"

    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_sections');
    }
}

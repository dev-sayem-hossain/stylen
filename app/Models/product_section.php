<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product_section extends Model
{
    protected $fillable = [
        "section_id",
        "add_section_id",
        "product_id",
        "status"
    ];
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_sections');
    }
}

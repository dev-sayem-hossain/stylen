<?php

namespace App\Models;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Model;

class Size extends Model
{

    protected $fillable = ['name', 'status'];

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_size', 'size_id', 'product_id');
    }
}

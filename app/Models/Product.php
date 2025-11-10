<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'subcategory_id',
        'name',
        'slug',
        'price',
        'selling_price',
        'description',
    ];

    // ========== RELATIONSHIPS ==========

    public function category()
    {
        return $this->belongsTo(Category::class)->select('id', 'name', 'slug');
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class)->select('id', 'name', 'slug');
    }

    public function productVariants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function variants()
    {
        // Alias for productVariants() - remove if not used separately
        return $this->productVariants();
    }

    public function productImage()
    {
        return $this->hasOne(ProductImage::class)->select('id','product_id','featured_image', 'gallery_image');
    }

    public function productImages()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function productGallery()
    {
        // Alias of productImages() - optional
        return $this->productImages();
    }

    public function gallery_image()
    {
        // Can be removed; it's a subset of productImages()
        return $this->productImages()->select('id', 'product_id', 'gallery_image');
    }

    public function firstImage()
    {
        return $this->hasOne(ProductImage::class)->oldest();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function colors()
    {
        return $this->belongsToMany(Color::class, 'color_product', 'product_id', 'color_id');
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'product_size', 'product_id', 'size_id');
    }

    public function sections()
    {
        return $this->belongsToMany(Section::class, 'product_sections');
    }

    public function products()
    {
        // This relation is confusing: Product belongsToMany Product?
        // Probably not needed unless using self-relationships
        return $this->belongsToMany(Product::class, 'product_sections');
    }
}

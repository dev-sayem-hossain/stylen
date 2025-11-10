<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;

class BrowseCategory extends Model
{

    protected $fillable = [
        'category_id',
        'subcategory_id',
        'name',
        'image',
        'slug',
        'status',

    ];

  
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }
}

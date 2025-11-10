<?php

namespace App\Http\Controllers\Backend;

use App\Models\AddSection;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SectionContaoller extends Controller
{
    public function index($id)
    {
        $section = AddSection::findOrFail($id);

        $products = $section->products()
            ->with('productImage', 'productGallery')
            ->paginate(12);
        

        return view('frontend.section_products_show', compact('section', 'products'));
    }
}

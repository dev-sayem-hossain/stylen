<?php

namespace App\Http\Controllers\backend\category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    public function index($id = null)
    {
        $subcategories = Subcategory::latest()->get();
        $categories = Category::where('status', '=', true)->get();
        $editedSubcategory = null;

        if ($id) {
            $editedSubcategory = $subcategories->where('id', $id)->first();
        }
        return view('backend.category.subcategory', compact('subcategories', 'editedSubcategory', 'categories'));
    }

    public function storeAndUpdate(Request $request, $id = null)
    {
        $request->validate([
            "name" => "required|min:3",
            "category_id" => "required|exists:categories,id",
        ]);

        $isExists = Subcategory::where('id', '!=', $id)
            ->where('slug', str()->slug($request->name))
            ->exists();

        if ($isExists) {
            return back()->withErrors(['name' => 'This name already Exists']);
        }

        $subcategory = Subcategory::findOrNew($id);
        $subcategory->name = $request->name;
        $subcategory->slug = str()->slug($request->name);
        $subcategory->category_id = $request->category_id;

        if ($id) {
            $subcategory->status = $request->has('status');
        } else {
            $subcategory->status = true;
        }

        $subcategory->save();

        if ($id) {
            return redirect()->route('backend.subcategory.index')->with('success', 'Category updated successfully!');
        } else {
            return redirect()->route('backend.subcategory.index')->with('success', 'Category created successfully!');
        }
    }
}

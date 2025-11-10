<?php

namespace App\Http\Controllers\backend\category;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function index($id = null)
    {
        $categories = Category::latest()->get();
        $editedCategory = null;

        if ($id) {
            $editedCategory = $categories->where('id', $id)->first();
        }
        return view('backend.category.category', compact('categories', 'editedCategory'));
    }

    public function storeAndUpdate(Request $request, $id = null)
    {
        $request->validate([
            "name" => "required|min:3",
        ]);

        $isExists = Category::where('id', '!=', $id)
            ->where('slug', str()->slug($request->name))
            ->exists();
        if ($isExists) {
            return back()->withErrors(['name' => 'This name already Exists']);
        }
        $category = Category::findOrNew($id);
        $category->name = $request->name;
        $category->slug = str()->slug($request->name);
        if ($id) {
            $category->status = $request->status ?? false;
        }
        $category->save();
        if ($id) {
            return redirect()->route('backend.category.index')->with('success', 'Category updated successfully!');
        } else {
            return redirect()->route('backend.category.index')->with('success', 'Category created successfully!');
        }
    }
}

<?php

namespace App\Http\Controllers\Backend;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\BrowseCategory;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class BrowseController extends Controller
{
    public function index($id = null)
    {
        $editedCategory = $id ? BrowseCategory::findOrFail($id) : null;
        $browseCategories = BrowseCategory::with(['category', 'subcategory'])->paginate(5);
        $categories    = Category::where('status', 1)->get();
        return view('backend.browse-category.browse_category', compact('categories', 'browseCategories', 'editedCategory'));
    }

    public function getSubcategories(Request $request)
    {
        if (!$request->has('category_id')) {
            return response()->json(['error' => 'No category ID provided'], 400);
        }
        $subCategories = Subcategory::where('category_id', $request->category_id)
            ->where('status', 1)
            ->get();
        return response()->json($subCategories);
    }
    public function browseCategory($slug)
    {
        $category = Category::where('slug', $slug)->first();
    }
    public function storeAndUpdate(Request $request, $id = null)
    {
        $isUpdate = $id !== null;
        $browseCategory = $isUpdate ? BrowseCategory::findOrFail($id) : new BrowseCategory;

        $slug = Str::slug($request->category_name);

        // Validation
        $request->validate([

            'category_name' => [
                'required',
                'string',
                Rule::unique('browse_categories', 'name')->ignore($id),
            ],
            'subcategory_id' => 'nullable|integer|exists:subcategories,id',
            'category_image' => $isUpdate
                ? 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
                : 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Check for duplicate slug
        $isExists = BrowseCategory::where('id', '!=', $id)
            ->where('slug', $slug)
            ->exists();
        if ($isExists) {
            return back()->withErrors(['category_name' => 'This name already exists.']);
        }

        // Handle image upload
        if ($request->hasFile('category_image')) {
            // Delete old image if updating
            if ($isUpdate && $browseCategory->image && file_exists(public_path($browseCategory->image))) {
                unlink(public_path($browseCategory->image));
            }

            $image = $request->file('category_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $imagePath = 'storage/browse_categories/' . $imageName;
            $image->move(public_path('storage/browse_categories'), $imageName);

            $browseCategory->image = $imagePath;
        }

        // Set/update fields
        $browseCategory->category_id = $request->category_id;
        $browseCategory->subcategory_id = $request->subcategory_id;
        $browseCategory->name = $request->category_name;
        $browseCategory->slug = $slug;
        $browseCategory->status = $request->status ? 1 : 0;
        $browseCategory->save();

        $message = $isUpdate ? 'Category updated successfully!' : 'Category created successfully!';
        return redirect('backend/dashboard/browse-category')->with('success', $message);
    }

    function delete($id)
    {
        $browseCategory = browseCategory::find($id);
        if ($browseCategory->image && file_exists(public_path($browseCategory->image))) {
            unlink(public_path($browseCategory->image));
        }
        $browseCategory->delete();
        return redirect()->back()->with('success', 'Client deleted successfully.');
    }
}

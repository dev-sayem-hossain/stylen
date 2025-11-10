<?php

namespace App\Http\Controllers\Backend;

use App\Models\Product;
use App\Models\Section;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AddSectionController extends Controller
{
    public function index($id = null)
    {
        $editedSection = null;
        if ($id) {
            $editedSection = Section::findOrFail($id);
        }
        $products = Product::with('firstImage')->where('status', true)->paginate(14);
        $allSections = Section::get();
        return view('backend.section.index', compact('products', 'allSections', 'editedSection'));
    }

    public function storeOrUpdate(Request $request, $id = null)
    {
        $isUpdate = $id !== null;

        $rules = [
            'title' => 'required|string|max:255',
            'position' => 'required|string|in:top,middle,bottom',
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
            'image_position' => 'nullable|string|in:left,right',
        ];


        if (!$isUpdate) {
            $rules['banner1'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3072';
            $rules['banner2'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:3072';
        } else {
            if ($request->hasFile('banner1')) {
                $rules['banner1'] = 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:3072';
            }
            if ($request->hasFile('banner2')) {
                $rules['banner2'] = 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:3072';
            }
        }

        $request->validate($rules);
        $section = Section::findOrNew($id);
        $section->title = $request->title;
        $section->position = $request->position;
        $section->image_position = $request->image_position;
        if ($id) {
            $section->status = $request->status ?? false;
        }

        if ($request->hasFile('banner1')) {
            $section->banner1 = $request->file('banner1')->store('sections', 'public');
        }

        if ($request->hasFile('banner2')) {
            $section->banner2 = $request->file('banner2')->store('sections', 'public');
        }

        $section->save();
        $section->products()->sync($request->product_ids);
        return redirect(route('backend.section.index'))->with('success', $isUpdate ? 'Section updated successfully!' : 'Section created successfully!');
    }

    public function delete($id)
    {
        $section = Section::findOrFail($id);

        // Banner1 delete
        if ($section->banner1 && file_exists(public_path('storage/' . $section->banner1))) {
            unlink(public_path('storage/' . $section->banner1));
        }

        // Banner2 delete
        if ($section->banner2 && file_exists(public_path('storage/' . $section->banner2))) {
            unlink(public_path('storage/' . $section->banner2));
        }

        // Delete section and detach products
        $section->products()->detach();
        $section->delete();

        return redirect(route('backend.section.index'))->with('success', 'Section deleted successfully.');
    }
}

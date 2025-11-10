<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\AddSection;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;


class SectionController extends Controller
{
    function index($id = null)
    {
        $editSection = null;
        if ($id) {
            $editSection = AddSection::findOrFail($id);
        }
        $products = Product::with('firstImage')->where('status', true)->get();
        $addSections = AddSection::get();
        return view('backend.section.add-section', compact('addSections', 'editSection', 'products'));
    }

    public function storeOrUpdate(Request $request, $id = null)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'position' => 'required|string|in:top,middle,bottom',
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
        ]);



        $section = AddSection::findOrNew($id);
        $section->title = $request->title;
        $section->position = $request->position;
        if ($id) {
            $section->status = $request->status ?? false;
        }



        $section->save();
        $section->products()->sync($request->product_ids);
        return redirect(route('backend.add-section.index'))->with('success', $id ? 'Section updated successfully!' : 'Section created successfully!');
    }

    public function delete($id)
    {
        $section = AddSection::findOrFail($id);
        $section->delete();

        return redirect(route('backend.section.index'))->with('success', 'Section deleted successfully.');
    }
}

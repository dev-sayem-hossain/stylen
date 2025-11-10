<?php

namespace App\Http\Controllers\backend\attribute;

use App\Http\Controllers\Controller;
use App\Models\Size;
use Illuminate\Http\Request;


class SizeController extends Controller
{
    public function index($id = null)
    {
        $sizes = Size::latest()->get();
        $editeSize = null;
        if ($id) {
            $editeSize = $sizes->where('id', $id)->first();
        }
        return view('backend.attributes.add_size', compact('sizes', 'editeSize'));
    }

    public function storeAndUpdate(Request $request, $id = null)
    {

        $request->validate([
            'name' => 'required|max:100',
        ]);

        $isExists = Size::where('id', '!=', $id)
            ->where('name', $request->name)
            ->exists();

        if ($isExists) {
            return back()->withErrors(['name' => 'This name already exists']);
        }

        $size = Size::findOrNew($id);
        $size->name = $request->name;
        if ($id) {
            $size->status = $request->has('status') ? true : false;
        }

        $size->save();

        if ($id) {
            return redirect()->route('backend.size.index')->with('success', 'Size updated successfully!');
        } else {
            return redirect()->route('backend.size.index')->with('success', 'Size created successfully!');
        }
    }
}

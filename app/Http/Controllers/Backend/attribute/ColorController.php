<?php

namespace App\Http\Controllers\backend\attribute;

use App\Models\Color;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;


class ColorController extends Controller
{
    public function index($id = null)
    {
        $colors = color::latest()->get();
        $editecolor = null;
        if ($id) {
            $editecolor = $colors->where('id', $id)->first();
        }
        return view('backend.attributes.add_color', compact('colors', 'editecolor'));
    }

    public function storeAndUpdate(Request $request, $id = null)
    {
        $request->validate([
            'name'  => 'required|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp',
        ]);

        if ($request->hasFile('image')) {
            if ($id) {
                $old = Color::find($id)?->image;
                if ($old && Storage::disk('public')->exists('images/color/' . $old)) {
                    Storage::disk('public')->delete('images/color/' . $old);
                }
            }

            $file = $request->file('image');
            $fileName = Str::slug($request->name) . '-' . time() . '.' . $file->extension();
            $file->storeAs('images/color', $fileName, 'public');
        }

        $exists = Color::where('id', '!=', $id)
            ->where('name', $request->name)
            ->exists();
        if ($exists) {
            return back()->withErrors(['name' => 'This name already exists']);
        }

        $color = Color::findOrNew($id);
        $color->name = $request->name;
        if (isset($fileName)) {
            $color->image = $fileName;
        }
        if ($id) {
            $color->status = $request->has('status');
        }

        $color->save();

        $msg = $id ? 'Color updated successfully!' : 'Color created successfully!';
        return redirect()->route('backend.color.index')->with('success', $msg);
    }
}

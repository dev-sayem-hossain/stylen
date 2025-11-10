<?php

namespace App\Http\Controllers\Backend;

use App\Models\BrandImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class BrandImageController extends Controller
{
    function index()
    {
        $gallaryInages = BrandImage::get();
        return view('backend.branding.index', compact('gallaryInages'));
    }
    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'brandImage'     => 'nullable|array|max:3',
            'brandImage.*'   => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'        => 'nullable|boolean',
            'id'            => 'nullable|integer|exists:brand_images,id',
        ]);

        // আগের রেকর্ড পাওয়া অথবা নতুন তৈরি
        $brandImage = BrandImage::first() ?? new BrandImage;

        // ছবি আপলোড লজিক (যেটা তোমার আগের কোডে আছে)

        if ($request->hasFile('brandImage')) {
            if ($brandImage->brand_image) {
                $oldImages = json_decode($brandImage->brand_image, true);
                foreach ($oldImages as $oldImage) {
                    if (Storage::disk('public')->exists($oldImage)) {
                        Storage::disk('public')->delete($oldImage);
                    }
                }
            }

            $storedPaths = [];
            foreach ($request->file('brandImage') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('gallary_image', $filename, 'public');
                $storedPaths[] = 'gallary_image/' . $filename;
            }

            $brandImage->brand_image = json_encode($storedPaths);
        }

        // Status সেট করো: checkbox unchecked হলে ফর্মে status থাকবে না, তাই check করার জন্য:
        $brandImage->status = $request->has('status') ? 1 : 0;

        $brandImage->save();

        return back()->with('success', 'Images uploaded or updated successfully.');
    }
}

<?php

namespace App\Http\Controllers\Backend;

use App\Models\Banner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index($id = null)
    {
        $banners = Banner::all();
        $editBanner = $id ? Banner::findOrFail($id) : null;
        return view('backend.banners.homepage-banners', compact('banners', 'editBanner'));
    }

    public function store(Request $request, $id = null)
    {
        $isUpdate = $id !== null;

        $request->validate([
            'link' => 'nullable|url',
            'image' => $isUpdate ? 'nullable|image|mimes:png,jpg,jpeg|max:2048' : 'required|image|mimes:png,jpg,jpeg|max:2048',
            'status' => 'nullable|boolean',
        ]);

        $imagePaths = [];

        if ($request->hasFile('image')) {
            $imageFile = $request->file('image');
            $extension = $imageFile->getClientOriginalExtension();
            $filenameWithoutExt = uniqid();

            // Save original
            $originalPath = 'banners/original_' . $filenameWithoutExt . '.' . $extension;
            Storage::disk('public')->putFileAs('banners', $imageFile, 'original_' . $filenameWithoutExt . '.' . $extension);
            $imagePaths['original'] = $originalPath;

            // Load with GD
            $imageResource = null;
            switch (strtolower($extension)) {
                case 'jpg':
                case 'jpeg':
                    $imageResource = imagecreatefromjpeg($imageFile->getPathname());
                    break;
                case 'png':
                    $imageResource = imagecreatefrompng($imageFile->getPathname());
                    break;
            }

            if ($imageResource) {
                // Desktop (1280x720)
                $desktopImage = $this->resizeImage($imageResource, 1280, 720);
                $desktopPath = storage_path('app/public/banners/desktop_' . $filenameWithoutExt . '.webp');
                imagewebp($desktopImage, $desktopPath, 90);
                imagedestroy($desktopImage);
                $imagePaths['desktop'] = 'banners/desktop_' . $filenameWithoutExt . '.webp';

                // Mobile (768x400)
                $mobileImage = $this->resizeImage($imageResource, 768, 400);
                $mobilePath = storage_path('app/public/banners/mobile_' . $filenameWithoutExt . '.webp');
                imagewebp($mobileImage, $mobilePath, 90);
                imagedestroy($mobileImage);
                $imagePaths['mobile'] = 'banners/mobile_' . $filenameWithoutExt . '.webp';

                imagedestroy($imageResource);
            }
        }

        if ($isUpdate) {
            $banner = Banner::findOrFail($id);

            if ($request->hasFile('image')) {
                Storage::disk('public')->delete([$banner->image, $banner->image_desktop, $banner->image_mobile]);
            }

            $banner->update([
                'link' => $request->link,
                'image' => $imagePaths['original'] ?? $banner->image,
                'image_desktop' => $imagePaths['desktop'] ?? $banner->image_desktop,
                'image_mobile' => $imagePaths['mobile'] ?? $banner->image_mobile,
                'status' => $request->status ?? $banner->status,
            ]);

            return to_route('backend.banners.index')->with('success', 'Banner updated successfully!');
        } else {
            Banner::create([
                'link' => $request->link,
                'image' => $imagePaths['original'],
                'image_desktop' => $imagePaths['desktop'],
                'image_mobile' => $imagePaths['mobile'],
                'status' => $request->status ?? true,
            ]);

            return back()->with('success', 'Banner uploaded successfully!');
        }
    }

    /**
     * Resize image with blank padding if needed, no crop.
     */
    private function resizeImage($imageResource, $targetWidth, $targetHeight)
    {
        $srcWidth = imagesx($imageResource);
        $srcHeight = imagesy($imageResource);
        $srcRatio = $srcWidth / $srcHeight;
        $targetRatio = $targetWidth / $targetHeight;

        if ($srcRatio > $targetRatio) {
            $newWidth = $targetWidth;
            $newHeight = (int)($targetWidth / $srcRatio);
        } else {
            $newHeight = $targetHeight;
            $newWidth = (int)($targetHeight * $srcRatio);
        }

        $dstImage = imagecreatetruecolor($targetWidth, $targetHeight);

        // Background fill: white
        $white = imagecolorallocate($dstImage, 255, 255, 255);
        imagefilledrectangle($dstImage, 0, 0, $targetWidth, $targetHeight, $white);

        $dstX = (int)(($targetWidth - $newWidth) / 2);
        $dstY = (int)(($targetHeight - $newHeight) / 2);

        imagecopyresampled(
            $dstImage,
            $imageResource,
            $dstX, $dstY,
            0, 0,
            $newWidth, $newHeight,
            $srcWidth, $srcHeight
        );

        return $dstImage;
    }

    public function delete($id)
    {
        $banner = Banner::findOrFail($id);

        Storage::disk('public')->delete([
            $banner->image,
            $banner->image_desktop,
            $banner->image_mobile
        ]);

        $banner->delete();

        return redirect()->back()->with('success', 'Banner deleted successfully.');
    }
}

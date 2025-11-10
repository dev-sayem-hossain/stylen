<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class SettingController extends Controller
{
    public function index()
    {
        $editSetting = Setting::first();
        $settings = Setting::get();
        return view('backend.settings.general_settings', compact('settings', 'editSetting'));
    }
    public function storeAnUpdate(Request $request)
    {
        // Step 1: Validate input
        $request->validate([
            'site_name'    => 'nullable|string|min:4|max:50',
            'site_email'   => 'nullable',
            'site_address' => 'nullable|string',
        ]);

        // Step 2: Fetch the first setting record or create new
        $setting = Setting::first() ?? new Setting;

        // Step 3: Update text fields with fallback
        $setting->site_name    = $request->input('site_name', $setting->site_name);
        $setting->site_email   = $request->input('site_email', $setting->site_email);
        $setting->site_phone   = $request->input('site_phone', $setting->site_phone);
        $setting->site_address = $request->input('site_address', $setting->site_address);
        $setting->site_worktime = $request->input('site_worktime', $setting->site_worktime);
        $setting->meta_pixel_code = $request->input('meta_pixel_code', $setting->meta_pixel_code);
        $setting->gtm_code = $request->input('gtm_code', $setting->gtm_code);
        $setting->site_description = $request->input('site_description', $setting->site_description);
        $setting->site_keywords = $request->input('site_keywords', $setting->site_keywords);

        // Step 4: Handle site_logo upload
        if ($request->hasFile('site_logo')) {
            // Delete old logo if exists
            if ($setting->site_logo && file_exists(public_path($setting->site_logo))) {
                unlink(public_path($setting->site_logo));
            }

            $logo = $request->file('site_logo');
            $logoPath = $logo->store('logos', 'public'); // storage/app/public/logos
            $setting->site_logo = 'storage/' . $logoPath;
        }

        // Step 5: Handle site_favicon upload
        if ($request->hasFile('site_favicon')) {
            // Delete old favicon if exists
            if ($setting->site_favicon && file_exists(public_path($setting->site_favicon))) {
                unlink(public_path($setting->site_favicon));
            }

            $favicon = $request->file('site_favicon');
            $faviconPath = $favicon->store('logos', 'public'); // storage/app/public/logos
            $setting->site_favicon = 'storage/' . $faviconPath;
        }

        // Step 6: Save to database
        $setting->save();

        return back()->with('success', 'Settings saved successfully.');
    }
}

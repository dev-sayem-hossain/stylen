<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;

class PaymentSettingController extends Controller
{
    public function index()
    {
        $setting = PaymentSetting::first();
        return view('backend.payment.payment-setting', compact('setting'));
    }

    public function storeOrUpdate(Request $request)
{
    $request->validate([
        'delivery_fee_inside_dhaka' => 'nullable|numeric',
        'delivery_fee_outside_dhaka' => 'nullable|numeric',
    ]);

    $setting = PaymentSetting::first();

    $data = [
        'cod' => $request->has('cod'),
        'bkash' => $request->has('bkash'),
        'nagad' => $request->has('nagad'),
        'delivery_fee_inside_dhaka_status' => $request->has('delivery_fee_inside_dhaka_status'),
        'delivery_fee_inside_dhaka' => $request->delivery_fee_inside_dhaka,
        'delivery_fee_outside_dhaka_status' => $request->has('delivery_fee_outside_dhaka_status'),
        'delivery_fee_outside_dhaka' => $request->delivery_fee_outside_dhaka,
    ];

    if ($setting) {
        $setting->update($data);
    } else {
        PaymentSetting::create($data);
    }

    return redirect()->back()->with('success', 'Payment settings updated successfully.');
}

public function toggleDeliveryStatus(Request $request)
{
    $request->validate([
        'type' => 'required|in:inside,outside',
        'status' => 'required|boolean'
    ]);

    $setting = PaymentSetting::first();

    if (!$setting) {
        $setting = PaymentSetting::create();
    }

    if ($request->type === 'inside') {
        $setting->delivery_fee_inside_dhaka_status = $request->status;
    } else {
        $setting->delivery_fee_outside_dhaka_status = $request->status;
    }

    $setting->save();

    return response()->json(['message' => 'Delivery status updated successfully']);
}

public function ajaxUpdate(Request $request)
{
    $setting = PaymentSetting::first() ?? new PaymentSetting();

    if ($request->mode === 'delivery_status') {
        // Map frontend `type` to correct DB field
        $map = [
            'inside'     => 'delivery_fee_inside_dhaka_status',
            'outside'    => 'delivery_fee_outside_dhaka_status',
            'sub_urban'  => 'delivery_fee_dhaka_sub_urban_status',
        ];

        $field = $map[$request->type] ?? null;

        if ($field) {
            $setting->$field = $request->status;
        } else {
            return response()->json(['message' => 'Invalid delivery type.'], 422);
        }

    } else {
        $setting->{$request->key} = $request->value;
    }

    $setting->save();

    return response()->json(['message' => 'Setting updated successfully']);
}



}

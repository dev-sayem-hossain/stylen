<?php

namespace App\Http\Controllers\Backend;

use App\Models\Message;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    public function index()
    {
        $messageData = Message::first();
        return view('backend.message.message', compact('messageData'));
    }

    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'logo'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'  => 'nullable|boolean',
        ]);

        $message = Message::first() ?? new Message;

        $message->message = $request->input('message', $message->message);
        $message->status  = $request->status ?? false;

        if ($request->hasFile('image')) {
            if ($message->image && Storage::disk('public')->exists($message->image)) {
                Storage::disk('public')->delete($message->image);
            }
            $imagePath = $request->file('image')->store('message_bg', 'public');
            $message->image = $imagePath;
        }

        if ($request->hasFile('logo')) {
            if ($message->logo && Storage::disk('public')->exists($message->logo)) {
                Storage::disk('public')->delete($message->logo);
            }
            $logoPath = $request->file('logo')->store('logos', 'public');
            $message->logo = $logoPath;
        }

        $message->save();

        return back()->with('success', 'Messages saved successfully.');
    }
}
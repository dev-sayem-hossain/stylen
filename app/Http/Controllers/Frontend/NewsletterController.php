<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function index()
    {
        $emails = Newsletter::latest()->get();
        return view('backend.newsletter.subscribers', compact('emails'));
    }
    public function addEmail(Request $request)
    {



        $request->validate([
            'email' => 'required|email|unique:newsletter,email',
        ], [
            'email.required' => 'Please enter a valid email',
            'email.email' => 'Please enter a valid email',
            'email.unique' => 'This email is already subscribed',
        ]);
        $email = new Newsletter();
        $email->email = $request->email;
        $email->save();

        return response()->json(['message' => 'Thanks for subscribing!']);
    }
}

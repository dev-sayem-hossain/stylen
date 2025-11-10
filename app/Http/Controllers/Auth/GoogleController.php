<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // Redirect to Google OAuth page
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Handle callback from Google
public function handleGoogleCallback()
{
    $User = Socialite::driver('google')->user();

    $findUser = User::where('google_id', $User->id)->first();

    if ($findUser) {
        // ✅ লগইনের আগেই আপডেট করে নাও
        $findUser->update(['last_login_at' => now()]);

        Auth::login($findUser);
        return redirect()->route('dashbaord')->with('success', 'Login successful');
    } else {
        $newUser = User::create([
            'name' => $User->name,
            'email' => $User->email,
            'google_id' => $User->id,
            'password' => encrypt('1@423&^4#$56d$%ummy'),
            'last_login_at' => now(), // ✅ ইউজার নতুন হলে এখানেও সেট করে দাও
        ]);

        $newUser->assignRole('customer');

        Auth::login($newUser);
        return redirect()->route('dashbaord')->with('success', 'Login successfull');
    }
}
}

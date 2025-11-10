<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;

class FacebookController extends Controller
{
    // Redirect to Facebook OAuth page
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    // Handle callback from Facebook
    public function handleFacebookCallback()
{
    $User = Socialite::driver('facebook')->user();

    $findUser = User::where('facebook_id', $User->id)->first();

    if ($findUser) {
        $findUser->update(['last_login_at' => now()]);
        Auth::login($findUser);
        return redirect()->route('home')->with('success', 'Login successful');
    } else {
        $newUser = User::create([
            'name' => $User->name,
            'email' => $User->email,
            'facebook_id' => $User->id,
            'password' => encrypt('123456dummy'),
            'last_login_at' => now(), 
        ]);

        $newUser->assignRole('customer');
        Auth::login($newUser);
        return redirect()->route('home')->with('success', 'Login successful');
    }
}
}

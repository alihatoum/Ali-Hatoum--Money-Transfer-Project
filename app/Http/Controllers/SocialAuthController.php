<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    
    public function redirectGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name'     => $googleUser->getName() ?? $googleUser->getNickname(),
                'password' => Hash::make('google_default_password'),
                'role'     => 'user',
                'balance'  => 10000,
            ]
        );

        Auth::login($user);

        return redirect('/user/dashboard');
    }

    // ===== FACEBOOK =====
    public function redirectFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function callbackFacebook()
    {
        $fbUser = Socialite::driver('facebook')->stateless()->user();

        $user = User::firstOrCreate(
            ['email' => $fbUser->getEmail()],
            [
                'name'     => $fbUser->getName() ?? $fbUser->getNickname(),
                'password' => Hash::make('facebook_default_password'),
                'role'     => 'user',
            ]
        );

        Auth::login($user);

        return redirect('/user/dashboard');
    }
}

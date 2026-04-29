<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    // 1. Function that send user to google gate
    public function redirect()
    {
        /** @var \Laravel\Socialite\Two\GoogleProvider $provider */
        $provider = Socialite::driver('google');
        
        return $provider->stateless()->redirect();
    }

    // 2. Function callback user when google send back to system
    public function callback()
    {
        try {
            /** @var \Laravel\Socialite\Two\GoogleProvider $provider */
            $provider = Socialite::driver('google');
            
            $googleUser = $provider->stateless()->user();

            // 1. Cuba cari guna google_id dulu
            $user = User::where('google_id', $googleUser->getId())->first();

            // 2. Kalau tak jumpa, cuba cari guna email
            if (!$user) {
                $user = User::where('email', $googleUser->getEmail())->first();
            }

            if ($user) {
                // Scenario A
                $user->update(['google_id' => $googleUser->getId()]);
                Auth::login($user);
                return redirect('/profile');
            } else {
                // Scenario B
                $userEmail = $googleUser->getEmail();
                //get username with cut @
                $autoUname = explode('@', $userEmail)[0];
                $newUser = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'username' => $autoUname, 
                    'password' => bcrypt(str()->random(24)), 
                ]);

                Auth::login($newUser);
                return redirect('/profile');
            }
        } catch (\Exception $e) {
            return redirect('/login');
        }
    }
}
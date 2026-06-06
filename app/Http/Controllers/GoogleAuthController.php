<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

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
    public function callback(Request $request)
    {
        try {
            /** @var \Laravel\Socialite\Two\GoogleProvider $provider */
            $provider = Socialite::driver('google');
            
            $googleUser = $provider->stateless()->user();

            // 1. Cuba cari guna google_id dulu
            $user = User::where('google_id', $googleUser->getId())->first();

            // 2. Kalau tak jumpa, cuba cari pakai email :)
            if (!$user) {
                $user = User::where('email', $googleUser->getEmail())->first();
            }

            if ($user) {
                // Scenario A: User exists, update google_id if missing
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser->getId()]);
                }
                
                Auth::login($user);
                $request->session()->regenerate();
                
                return redirect()->intended('/home');
            } else {
                // Scenario B: New user
                $userEmail = $googleUser->getEmail();
                $baseUname = explode('@', $userEmail)[0];
                
                // Ensure username is unique
                $username = $baseUname;
                while (User::where('username', $username)->exists()) {
                    $username = $baseUname . Str::lower(Str::random(4));
                }

                $newUser = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'username' => $username, 
                    'password' => bcrypt(Str::random(24)), 
                ]);

                Auth::login($newUser);
                $request->session()->regenerate();
                
                return redirect('/profile');
            }
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Something went wrong with Google Sign-In. Please try again.');
        }
    }
}
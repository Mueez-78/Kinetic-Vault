<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class URegisterController extends Controller
{
    public function showForm(){ //Create funtion for home page
        return view ('account.register');
    }
    public function register(Request $request)
    {
        $incomingFields = $request -> validate([
            
            'name' => ['required', 'min:3', 'max:30'],
            'username' => ['required', 'min:3', 'max:30', Rule::unique('users', 'username')],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => ['required', 'min:4', 'max:10']

        ]);
        $incomingFields ['password'] = bcrypt($incomingFields['password']);
        $user = User::create($incomingFields);  //Store data variable in database (like query)
        Auth::login($user);
        $request->session()->regenerate();
        return redirect('/profile');
    }
    public function updateImage(Request $request)
    {
        // 1. Pastikan gambar sah
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = auth()->user();

        // 2. Simpan fail gambar fizikal ke dalam folder 'profiles'
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('profiles', 'public');
            
            // 3. Simpan nama fail (path) ke dalam database
            $user->update([
                'profile_image' => $imagePath
            ]);
        }

        return back(); // Kembali ke halaman profil selepas selesai
    }
    
}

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
        // 1. make sure its a picture
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = auth()->user();

        // 2. store pysical picture in folder 'profiles'
        if ($request->hasFile('profile_image')) {
            $imagePath = $request->file('profile_image')->store('profiles', 'public');
            
            // 3.store fail path to database
            $user->update([
                'profile_image' => $imagePath
            ]);
        }

        return back(); // Return to profile page when its success
    }

    public function updateProfile(Request $request)
{
    $user = auth()->user();

    // 1. Sahkan data (Validasi)
    $incomingFields = $request->validate([
        'username' => ['required', 'min:3', 'max:30', Rule::unique('users', 'username')->ignore($user->id)],
        'name' => ['required', 'min:3', 'max:50'], // Tambah validasi untuk Full Name
        'phone_number' => ['nullable', 'string', 'max:20'],
    ]);

    // 2. Simpan ke database (Update kedua-dua Username dan Full Name)
    $user->update([
        'username' => $incomingFields['username'],
        'name'     => $incomingFields['name'],
        'phone_number' => $incomingFields['phone_number'],
    ]);

    return back()->with('success', 'Profile updated successfully!');
}
    
}

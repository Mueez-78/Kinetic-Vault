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
    
}

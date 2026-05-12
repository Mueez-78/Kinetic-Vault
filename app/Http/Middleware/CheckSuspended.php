<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckSuspended
{
    public function handle(Request $request, Closure $next): Response
    {
        // Semak jika user sedang login DAN status mereka adalah 'suspended'
        if (Auth::check() && Auth::user()->status === 'suspended') {
            
            // Tendang mereka keluar (Log out)
            Auth::logout();
            
            // Bersihkan sesi mereka
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            // Hantar mereka balik ke halaman login dengan mesej amaran
            return redirect('/login')->with('error', 'Your account has been suspended by the Admin for some reason. Please contact us for more information..');
        }

        return $next($request);
    }
}
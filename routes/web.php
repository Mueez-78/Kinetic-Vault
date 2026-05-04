<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\URegisterController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\ULoginController;
use App\Http\Controllers\LockerController;


//-----USER------
// 1. PUBLIC ROUTES
// Redirect the root URL
Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/home');
    }
    return redirect('/login');
});

// 2. AUTHENTICATION ROUTES (Guests Only)
// Standard Registration
Route::get('/register', [URegisterController::class, 'showForm'])->middleware('guest');
Route::post('/register', [URegisterController::class, 'register'])->middleware('guest');

// Standard Login
Route::get('/login', [ULoginController::class, 'showForm'])->name('login')->middleware('guest');
Route::post('/login', [ULoginController::class, 'login'])->middleware('guest');

// Google OAuth Login
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect']);
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);
// 3. PROTECTED ROUTES (Authenticated Users Only)
// Logout action
Route::post('/logout', [ULoginController::class, 'logout'])->middleware('auth');

// User Dashboard
Route::get('/home', function () {
    return view('user.home');
})->middleware('auth');

// User Profile Page
Route::get('/profile', function () {
    return view('account.profile');
})->middleware('auth');

Route::post('/profile/update-image', [App\Http\Controllers\URegisterController::class, 'updateImage']);
Route::post('/profile/update-info', [App\Http\Controllers\URegisterController::class, 'updateProfile']);

Route::get('/lockers', [LockerController::class, 'index'])->middleware('auth');

//Functio when user want to booking locker
Route::get('/booking', [LockerController::class, 'booking'])->middleware('auth');
// Laluan selepas pengguna balik dari ToyyibPay
Route::get('/payment/return', [LockerController::class, 'paymentReturn'])->middleware('auth');

//Funtion when user want to checkout
Route::get('/checkout', [LockerController::class, 'checkout'])->middleware('auth');
// Route for toyyibpay payment
Route::post('/payment/process', [LockerController::class, 'processPayment'])->middleware('auth');


//----ADMIN----
//Admin Login
Route::prefix('admin')->group(function () {
    
    //Route Dashboard Admin (URL: /admin/dashboard)
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); //// Memanggil fail resources/views/admin/dashboard.blade.php
    });

    //?
   Route::get('/lockers', [LockerController::class, 'adminIndex']);

    //Store Data Add Locker
    Route::post('/lockers', [LockerController::class, 'store']);

    // LALUAN BAHARU: Kemas kini status Maintenance & Padam Loker
    Route::put('/lockers/{id}/maintenance', [LockerController::class, 'toggleMaintenance']);
    Route::delete('/lockers/{id}', [LockerController::class, 'destroy']);

});
//untuk report page
Route::get('/report', function () {
    return view('user.helpdesk.report');
})->middleware('auth');
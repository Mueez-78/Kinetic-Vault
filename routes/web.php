<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\URegisterController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\ULoginController;
use App\Http\Controllers\LockerController;
use App\Http\Controllers\AdminController;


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
    
    // =========================================================
    // 1. KOD TUKANG SAPU (AUTO-EXPIRE & PENALTI) YANG LEBIH BIJAK
    // =========================================================
    // Cari sewaan yang dah tamat masa, tak kira status dia Active ATAU Overdue
    $expiredRentals = \App\Models\Rental::with('locker')
        ->whereIn('status', ['Active', 'Overdue']) // <--- KITA UBAH DI SINI
        ->where('end_time', '<', now()) 
        ->get();

    foreach($expiredRentals as $rental) {
       /** @var \App\Models\Rental $rental */ //avoid warning for "upadate"
        
        // 1. change rent sttus to 'Overdue' (if not change yet)
        if ($rental->status != 'Overdue') {
            $rental->update(['status' => 'Overdue']);
        }
        
        // 2. check if penalty bill already exist
        $existingPenalty = \App\Models\Penalty::where('rental_id', $rental->id)->first();
        
        // 3. if not exist yet, create new bil
        if(!$existingPenalty) {
            \App\Models\Penalty::create([
                'user_id'          => $rental->user_id,
                'rental_id'        => $rental->id,
                'overstay_minutes' => 0, 
                'penalty_amount'   => 5.00, // penalty charge RM5.00
                'status'           => 'Pending',
            ]);
        }
    }

    // 2. take 3 locker status 'Available'
    $availableLockers = \App\Models\Locker::where('status', 'Available')->take(3)->get();
    
    // 3. Semak jika pengguna ada sewaan yang MASIH 'Active' ATAU 'Overdue'
    $activeRental = \App\Models\Rental::with('locker')
        ->where('user_id', auth()->id())
        ->whereIn('status', ['Active', 'Overdue']) 
        ->orderBy('created_at', 'desc')
        ->first(); 

    // send both to view
    return view('user.home', compact('availableLockers', 'activeRental'));
})->middleware('auth');

Route::post('/rental/{id}/finish', [LockerController::class, 'finishRental'])->middleware('auth');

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

//Penalty
// route for penlty payment (Hantar ke ToyyibPay)
Route::get('/penalty/process', [LockerController::class, 'processPenalty'])->middleware('auth');

// route after user back from toyyibpay (penalty)
Route::get('/penalty/return', [LockerController::class, 'penaltyReturn'])->middleware('auth');

//Funtion when user want to checkout
Route::get('/checkout', [LockerController::class, 'checkout'])->middleware('auth');
// Route for toyyibpay payment
Route::post('/payment/process', [LockerController::class, 'processPayment'])->middleware('auth');

//Route for Extend Time
Route::get('/extend', [LockerController::class, 'extendPage'])->middleware('auth');
Route::post('/extend/process', [LockerController::class, 'processExtend'])->middleware('auth');
Route::get('/extend/return', [LockerController::class, 'extendReturn'])->middleware('auth');

// Route for My Rentals
Route::get('/my-rentals', [App\Http\Controllers\RentalController::class, 'index']);

// Route for Payment History
Route::get('/history', [App\Http\Controllers\LockerController::class, 'paymentHistory'])->middleware('auth');

//receipt
Route::get('/receipt/{payment_id}', [LockerController::class, 'showReceipt'])->middleware('auth');

//----ADMIN----
//Admin Login
Route::prefix('admin')->group(function () {
    
    //Route Dashboard Admin (URL: /admin/dashboard)
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    

    // Admin Settings Page
    Route::get('/settings', function () {
        return view('admin.settings.index');
    });

    //?
   Route::get('/lockers', [LockerController::class, 'adminIndex']);

    //Store Data Add Locker
    Route::post('/lockers', [LockerController::class, 'store']);

    // Update Locker (Edit)
    Route::put('/lockers/{id}', [LockerController::class, 'update']);

    // LALUAN BAHARU: Kemas kini status Maintenance & Padam Loker
    Route::put('/lockers/{id}/maintenance', [LockerController::class, 'toggleMaintenance']);
    Route::delete('/lockers/{id}', [LockerController::class, 'destroy']);

});
// ==========================================
// HELPDESK / ISSUE REPORT ROUTES
// ==========================================
use App\Http\Controllers\IssueReportController;

// 1. Route untuk User (hantar report & tengok page)
Route::get('/report', function () {
    return view('user.helpdesk.report');
})->middleware('auth');

Route::post('/submit-report', [IssueReportController::class, 'store'])->name('reports.store');

// 2. Route untuk Admin (Uruskan report)
// Admin tengok senarai report
Route::get('/admin/reports', [IssueReportController::class, 'adminIndex'])->name('admin.reports.index');

// Admin tengok butiran report (TAMBAH DI SINI)
Route::get('/admin/reports/{id}', [IssueReportController::class, 'show'])->name('admin.reports.show');

// Admin update status report
Route::post('/admin/reports/{id}/update', [IssueReportController::class, 'updateStatus'])->name('admin.reports.update');
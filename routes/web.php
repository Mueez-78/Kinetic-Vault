<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\URegisterController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\ULoginController;
use App\Http\Controllers\LockerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\IssueReportController;
use App\Models\Payment;
use App\Http\Controllers\Admin\SettingsController;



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
Route::post('/logout', [ULoginController::class, 'logout'])->name('logout')->middleware('auth');
// User Dashboard
Route::get('/home', function () {
    
    // =========================================================
    // 1. SMARTER SWEEPER CODE (AUTO-EXPIRE & PENALTY)
    // =========================================================
    // Find rentals that have expired, regardless of whether the status is Active OR Overdue
    $expiredRentals = \App\Models\Rental::with('locker')
        ->whereIn('status', ['Active', 'Overdue']) 
        ->where('end_time', '<', now()) 
        ->get();

    foreach($expiredRentals as $rental) {
       /** @var \App\Models\Rental $rental */ 
        
        // 1. change rent status to 'Overdue' (if not change yet)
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
                'penalty_amount'   => 5.00, // This is the default creation, dynamic calculation happens in UI
                'status'           => 'Pending',
            ]);
        }
    }


    // 1.5 AUTO-RELEASE EXPIRED RESERVATIONS (5-Minute Freeze)
    // =========================================================
    \App\Models\Locker::where('status', 'Reserved')
        ->where('reserved_until', '<', now())
        ->update([
            'status' => 'Available',
            'reserved_until' => null
        ]);
        
    // 2. take 3 locker status 'Available'
    $availableLockers = \App\Models\Locker::where('status', 'Available')->take(3)->get();
    
    // 3. Check if the user has a rental that is STILL 'Active' OR 'Overdue'
    $activeRental = \App\Models\Rental::with('locker')
        ->where('user_id', auth()->id())
        ->whereIn('status', ['Active', 'Overdue']) 
        ->orderBy('created_at', 'desc')
        ->first(); 

    // =========================================================
    // 4. FETCH RECENT ACTIVITY (LATEST 3 NOTIFICATIONS)
    // =========================================================
    $recentActivities = \App\Models\Notification::where('user_id', auth()->id())
                        ->latest()
                        ->take(3)
                        ->get();

    // send everything to view
    return view('user.home', compact('availableLockers', 'activeRental', 'recentActivities'));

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
// Route after the user returns from ToyyibPay
Route::get('/payment/return', [LockerController::class, 'paymentReturn'])->middleware('auth');

//Penalty
// route for penalty payment (Send to ToyyibPay)
Route::get('/penalty/process', [LockerController::class, 'processPenalty'])->middleware('auth');

// route after user back from toyyibpay (penalty)
Route::get('/penalty/return', [LockerController::class, 'penaltyReturn'])->middleware('auth');

//Funtion when user want to checkout
Route::get('/checkout', [LockerController::class, 'checkout'])->middleware('auth');
// Route for toyyibpay payment
Route::post('/payment/process', [LockerController::class, 'processPayment'])->middleware('auth');

// Route for manual dashboard unlock
Route::post('/rental/{id}/unlock', [LockerController::class, 'unlockLocker'])->middleware('auth');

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

// NOTIFICATION & ALERTS (USER)
// ==========================================
Route::get('/alerts', [App\Http\Controllers\UserController::class, 'alerts'])->name('user.alerts')->middleware('auth');
Route::post('/notifications/mark-read/{id}', [App\Http\Controllers\UserController::class, 'markAsRead'])->middleware('auth'); // ADD THIS
Route::post('/notifications/mark-all-read', [App\Http\Controllers\UserController::class, 'markAllRead'])->name('notifications.markAllRead')->middleware('auth');
Route::delete('/notifications/clear', [App\Http\Controllers\UserController::class, 'clearAll'])->name('notifications.clearAll')->middleware('auth');
Route::get('/report', function () {
    // Check if this user has a locker rental that is STILL ONGOING (Active or Overdue)
    $hasActiveRental = \App\Models\Rental::where('user_id', auth()->id())
                                         ->whereIn('status', ['Active', 'Overdue'])
                                         ->exists();

    // Send this status to the report page
    return view('user.helpdesk.report', compact('hasActiveRental'));
})->middleware('auth')->name('reports.index');

// POST route to send complaint form (Make sure there is a name 'reports.store')
Route::post('/report', [App\Http\Controllers\IssueReportController::class, 'store'])->name('reports.store')->middleware('auth');

// Route for Voucher in the User section
Route::post('/booking/apply-voucher', [App\Http\Controllers\LockerController::class, 'applyVoucher'])->name('voucher.apply')->middleware('auth');
Route::post('/booking/remove-voucher', [App\Http\Controllers\LockerController::class, 'removeVoucher'])->name('voucher.remove')->middleware('auth');


//----ADMIN----
//Admin Login
Route::prefix('admin')->group(function () {
    
    //Route Dashboard Admin (URL: /admin/dashboard)
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    

    // Admin Settings Page
    /*Route::get('/settings', function () {
        return view('admin.settings.index');
    });*/

    //?
   Route::get('/lockers', [LockerController::class, 'adminIndex']);

    //Store Data Add Locker
    Route::post('/lockers', [LockerController::class, 'store']);

    // Update Locker (Edit)
    Route::put('/lockers/{id}', [LockerController::class, 'update']);

    // NEW ROUTE: Update Maintenance status & Delete Locker
    Route::put('/lockers/{id}/maintenance', [LockerController::class, 'toggleMaintenance']);
    Route::delete('/lockers/{id}', [LockerController::class, 'destroy']);

});
// ==========================================
// HELPDESK / ISSUE REPORT ROUTES (ADMIN)
// ==========================================
// Note: Route for User (GET /report and POST /report) is already at the top.

// 2. Route for Admin (Manage reports)
Route::prefix('admin')->group(function () {
    
    // Admin views the report list
    Route::get('/reports', [IssueReportController::class, 'adminIndex'])->name('admin.reports.index');

    // Admin views the report details
    Route::get('/reports/{id}', [IssueReportController::class, 'show'])->name('admin.reports.show');

    // Admin updates the report status
    Route::post('/reports/{id}/update', [IssueReportController::class, 'updateStatus'])->name('admin.reports.update');

    // Route Admin User Management
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'manageUsers'])->name('admin.users.index');

    //Finance route
    Route::get('/finance', [App\Http\Controllers\AdminController::class, 'finance'])->name('admin.finance.index');

    // User Management
    Route::get('/users', [AdminController::class, 'manageUsers'])->name('admin.users.index');
    Route::get('/users/{id}', [AdminController::class, 'showUser'])->name('admin.users.show');
    Route::post('/users/{id}/suspend', [AdminController::class, 'suspendUser'])->name('admin.users.suspend');

    // VOUCHER MANAGEMENT
    Route::get('/vouchers', [App\Http\Controllers\AdminController::class, 'manageVouchers'])->name('admin.vouchers.index');
    Route::post('/vouchers', [App\Http\Controllers\AdminController::class, 'storeVoucher'])->name('admin.vouchers.store');
    Route::delete('/vouchers/{id}', [App\Http\Controllers\AdminController::class, 'destroyVoucher'])->name('admin.vouchers.destroy');

    // AUDIT LOGS (ACTIVITY HISTORY)
    Route::get('/audit-logs', [App\Http\Controllers\AdminController::class, 'auditLogs'])->name('admin.audit-logs.index');

    
    Route::get('/settings', [SettingsController::class, 'index'])->name('admin.settings');
    Route::post('/settings/update', [SettingsController::class, 'update'])->name('admin.settings.update');
    

    Route::post('/settings/toggle-maintenance', [App\Http\Controllers\Admin\SettingsController::class, 'toggleAllMaintenance'])
     ->name('admin.settings.toggle-maintenance');

     // NEW ROUTE: Update Maintenance status & Delete Locker
    Route::put('/lockers/{id}/maintenance', [LockerController::class, 'toggleMaintenance']);
    Route::delete('/lockers/{id}', [LockerController::class, 'destroy']);
    
    // ADMIN OVERRIDE: Force Unlock Locker
    Route::post('/lockers/{id}/unlock', [LockerController::class, 'adminUnlock']);

    // ADMIN OVERRIDE: Force Reset Locker to Available & End Active Rental
    Route::post('/lockers/{id}/force-available', [LockerController::class, 'forceAvailable']);



    // Add this inside the prefix('admin') group
Route::get('/settings', [SettingsController::class, 'index'])->name('admin.settings');
Route::post('/settings/update', [SettingsController::class, 'update'])->name('admin.settings.update');

// --- ADD THESE TWO ROUTES ---
// Route for pricing display (actually already exists in SettingsController::index, 
// but if you want to put it in LockerController, use the route below)
Route::post('/settings/pricing/update', [LockerController::class, 'updatePricing'])->name('admin.pricing.update');
// ----------------------------
});
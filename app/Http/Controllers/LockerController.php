<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Locker;
use Illuminate\Support\Facades\Http; // For ToyyibPay
use App\Models\Rental;
use App\Models\Payment;
use App\Models\Penalty;
use App\Models\Receipt;
use Illuminate\Support\Str;

class LockerController extends Controller
{
    public function index(Request $request)
    {

        // AUTO-RELEASE EXPIRED RESERVATIONS
        Locker::where('status', 'Reserved')
            ->where('reserved_until', '<', now())
            ->update([
                'status' => 'Available',
                'reserved_until' => null
            ]);

        // Start empty query
        $query = Locker::query();

        // 1. If the user types in the Search box (searching for Location)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            // Find where the location matches the typed word
            $query->where('location', 'LIKE', '%' . $searchTerm . '%');
        }

        // 2. If the user clicks on the size button (Filter)
        if ($request->filled('size') && $request->size != 'All') {
            // Find lockers with the exact same size
            $query->where('size', $request->size);
        }

        // Get all lockers that meet the above conditions
        $lockers = $query->get();

        // Calculate the total for Summary Cards
        $totalAvailable = Locker::where('status', 'Available')->count();
        $totalMaintenance = Locker::where('status', 'Maintenance')->count();
        $totalOccupied = Locker::where('status', 'Occupied')->count(); // If any

        // Send data to index.blade.php file
        return view('user.locker.index', compact('lockers', 'totalAvailable', 'totalMaintenance', 'totalOccupied'));
    }

    // Function to display the locker list on the Admin Dashboard
    public function adminIndex()
    {
        // Get all locker data from the database, ordered by the latest
        $lockers = Locker::latest()->get(); 

        // Calculate totals for Admin Summary Cards
        $totalLockers = Locker::count();
        $totalAvailable = Locker::where('status', 'Available')->count();
        $totalOccupied = Locker::where('status', 'Occupied')->count();
        $totalMaintenance = Locker::where('status', 'Maintenance')->count();

        // Send this data to the admin/lockers/index.blade.php file
        return view('admin.lockers.index', compact('lockers', 'totalLockers', 'totalAvailable', 'totalOccupied', 'totalMaintenance'));
    }

    // Function to save a new locker from Admin
    public function store(Request $request)
{
    $validated = $request->validate([
        'locker_code' => 'required|unique:lockers,locker_code', 
        'size'        => 'required',
        'location'    => 'required',
    ]);

    // Ambil rate untuk saiz tersebut daripada mana-mana loker sedia ada
    // Jika tiada rekod, letak default 0.00 (Admin boleh update di Pricing Settings nanti)
    $existingLocker = Locker::where('size', $validated['size'])->whereNotNull('rate')->first();
    $rate = $existingLocker ? $existingLocker->rate : 0.00;

    Locker::create([
        'locker_code' => $validated['locker_code'],
        'size'        => $validated['size'],
        'location'    => $validated['location'],
        'rate'        => $rate, // 
        'hourly_rate' => $rate,
        'status'      => 'Available',
    ]);

    return redirect('/admin/lockers')->with('success', 'New locker added successfully!');
}

    // Function to toggle Maintenance status
    public function toggleMaintenance($id)
    {
        $locker = Locker::findOrFail($id);
        
        // Check: If the locker is under Maintenance, change back to Available. 
        // Otherwise, change its status to Maintenance.
        if ($locker->status === 'Maintenance') {
            $locker->status = 'Available';
            $message = 'Locker status changed to Available.';
        } else {
            $locker->status = 'Maintenance';
            $message = 'Locker set to Maintenance.';
        }
        
        $locker->save();

        return redirect()->back()->with('success', $message);
    }

    // Function to delete a locker from the database
    public function destroy($id)
    {
        $locker = Locker::findOrFail($id);
        $locker->delete();

        return redirect()->back()->with('success', 'Locker removed successfully!');
    }

    // Function to display the User Booking page
   public function booking(Request $request)
    {
        // Limit check has been removed from here so users can freely explore the booking page.

        // Capture 'locker_id' from the URL (e.g., /booking?locker_id=A01)
        // and find the locker in the database
        $locker = Locker::where('locker_code', $request->locker_id)->firstOrFail();
        
        // Send the found locker data to the booking page
        return view('user.locker.booking', compact('locker'));
    }

    // Function to display the Checkout page
    public function checkout(Request $request)
    {
        // 1. LIMIT CHECK: Does the user already have an Active or Overdue locker?
        $activeRental = Rental::where('user_id', auth()->id())
                            ->whereIn('status', ['Active', 'Overdue'])
                            ->first();

        if ($activeRental) {
            return redirect('/lockers')->with('error', 'Booking Limit Reached! You can only rent 1 locker at a time.');
        }

        // Find the locker based on the submitted locker_id
        $locker = Locker::where('locker_code', $request->locker_id)->firstOrFail();
        
        // 2. FREEZE LOGIC: Check if it's already reserved by someone else
        if ($locker->status !== 'Available') {
            return redirect('/lockers')->with('error', 'Sorry, this locker is currently reserved or occupied by someone else.');
        }

        // Freeze it for 5 minutes!
        $locker->update([
            'status' => 'Reserved',
            'reserved_until' => now()->addMinutes(5)
        ]);

        // Capture the duration and total price from the form
        $duration = (float) $request->duration;
        $totalPrice = $request->total_price;

        return view('user.billing.checkout', compact('locker', 'duration', 'totalPrice'));
    }

    // Function to save to database & call ToyyibPay
    public function processPayment(Request $request)
    {
        // 1. SECURITY CHECK (BACKUP): Prevent if user bypasses the booking page
        $activeRental = Rental::where('user_id', auth()->id())
                            ->whereIn('status', ['Active', 'Overdue'])
                            ->first();

        // Redirect back home if they try to cheat the system
        if ($activeRental) {
            return redirect('/home')->with('error', 'Transaction cancelled. You already have an active locker rental.');
        }

        // 1. Get locker information
        $locker = Locker::where('locker_code', $request->locker_id)->firstOrFail();
        $duration = $request->duration;
        $totalPrice = $request->total_price;

        // 2. Save Rental record (Status: Pending)
        $rental = new Rental();
        $rental->user_id = auth()->id();
        $rental->locker_id = $locker->id;
        $rental->status = 'Pending';
        $rental->start_time = now();
        $rental->end_time = now()->addMinutes((int)($request->duration * 60));
        //$rental->end_time = now()->addHours((int)$duration); // Add int also to avoid laravel error
        $rental->save();

        // 3. Save Payment record (Status: Pending)
        $payment = new Payment();
        $payment->rental_id = $rental->id;
        $payment->user_id = auth()->id();
        $payment->locker_id = $locker->id;
        $payment->amount = $totalPrice;
        $payment->payment_status = 'Pending';
        $payment->save();

        // 4. Call ToyyibPay API to generate a Bill
        $response = Http::asForm()->post(env('TOYYIBPAY_URI') . 'index.php/api/createBill', [
            'userSecretKey' => env('TOYYIBPAY_SECRET'),
            'categoryCode' => env('TOYYIBPAY_CATEGORY'),
            'billName' => 'Locker Rental #' . $locker->locker_code,
            'billDescription' => 'Rental for ' . $duration . ' hours',
            'billPriceSetting' => 1,
            'billPayorInfo' => 1,
            'billAmount' => $totalPrice * 100, // ToyyibPay reads in cents (RM2 = 200 cents)
            'billReturnUrl' => url('/payment/return'), // URL after user completes payment (redirect back to locker list first)
            'billCallbackUrl' => url('/api/payment/callback'), // URL for ToyyibPay to send "Success" notice
            'billExternalReferenceNo' => $payment->id, // Our Payment ID reference
            'billTo' => auth()->user()->name,
            'billEmail' => auth()->user()->email,
            'billPhone' => '0123456789', // Can be changed to get user's phone number from DB if available
        ]);

        $bill = $response->json();
        // dd($bill);

        // 5. Check if the bill was successfully created
        if (isset($bill[0]['BillCode'])) {
            $billCode = $bill[0]['BillCode'];

            // Update bill_code in our Payment database
            $payment->update(['bill_code' => $billCode]);

            // Redirect user to the ToyyibPay Sandbox payment screen
            return redirect(env('TOYYIBPAY_URI') . $billCode);
        }

        return back()->with('error', 'Failed to connect to the payment system.');
    }

    // Process payment data after the user is redirected back from ToyyibPay
    public function paymentReturn(Request $request)
    {
        // ToyyibPay returns these parameters in the URL (e.g., ?status_id=1&billcode=...)
        $status_id = $request->status_id; 
        $billcode = $request->billcode;
        $transaction_id = $request->transaction_id;

        // Fetch the corresponding payment record from the database using bill_code
        $payment = Payment::where('bill_code', $billcode)->first();

        if ($payment) {
            // status_id == 1 indicates the payment was SUCCESSFUL
            if ($status_id == 1) { 
                // 1. Update the payment record to PAID
                $payment->update([
                    'payment_status' => 'Paid',
                    'transaction_id' => $transaction_id,
                    'paid_at' => now(),
                ]);
                
                // Record action to Audit Logs
                \App\Models\AuditLog::record('Payment', 'Successful new booking payment for Locker #' . $payment->rental->locker->locker_code);

                // 2. Activate the locker record inside the rentals table
                $rental = Rental::find($payment->rental_id);
                if ($rental) {
                    $rental->update(['status' => 'Active']);
                }

                // 3. Change the physical locker status to Occupied
                $lockerToUpdate = Locker::find($payment->locker_id);
                if ($lockerToUpdate) {
                    $lockerToUpdate->update([
                        'status' => 'Occupied',
                        'door_action' => 'OPEN', // IOT TRIGGER: Tells ESP32 to unlock the locker unit
                        'reserved_until' => null
                    ]);
                }

                // --- NEW IN-APP NOTIFICATION ALERT SYSTEM ---
                // 4. Generate an in-app alert for the user's notification feed
                \App\Models\Notification::create([
                    'user_id' => $payment->user_id,
                    'title' => 'Payment Successful',
                    'message' => 'Your payment of RM' . number_format($payment->amount, 2) . ' for Locker #' . $payment->rental->locker->locker_code . ' was successful.',
                    'type' => 'Payment',
                    'is_read' => 0
                ]);
                // ---------------------------------------------

                // 5. Send the receipt email to the user
                \Illuminate\Support\Facades\Mail::to($payment->user->email)->send(new \App\Mail\ReceiptMail($payment));

                // 6. Redirect the user to their digital receipt view
                return redirect('/receipt/' . $payment->id)->with('success', 'Payment successful!');
            } 
            // If status_id is anything other than 1, the payment FAILED or was CANCELLED
            else {
                // Update the payment record to FAILED
                $payment->update([
                    'payment_status' => 'Failed'
                ]);

                // REVERT THE LOCKER BACK TO AVAILABLE
                $failedLocker = Locker::find($payment->locker_id);
                if ($failedLocker) {
                    $failedLocker->update([
                        'status' => 'Available',
                        'reserved_until' => null // Clear the timer
                    ]);
                }

                return redirect('/lockers')->with('error', 'Payment failed or was cancelled.');
            }
        }

        // Redirect if the payment record cannot be matched
        return redirect('/lockers')->with('error', 'Payment record not found.');
    }

    // Edit Locker (ADMIN)
    public function update(Request $request, $id)
{
    $request->validate([
        'locker_code' => 'required|string|max:255|unique:lockers,locker_code,' . $id, // Penting: ignore ID semasa supaya tidak conflict
        'size'        => 'required|string',
        'location'    => 'required|string|max:255',
    ]);

    $locker = Locker::findOrFail($id);

    // Dapatkan rate terkini untuk saiz baru tersebut
    // Kita ambil mana-mana loker yang saiz sama dan ada rate, 
    // jika tiada, kekalkan rate lama atau set 0.00
    $newRate = Locker::where('size', $request->size)
                     ->whereNotNull('rate')
                     ->value('rate') ?? $locker->rate;

    $locker->update([
        'locker_code' => $request->locker_code,
        'size'        => $request->size,
        'location'    => $request->location,
        'rate'        => $newRate, // Update rate sekali jika saiz berubah
    ]);

    return redirect()->back()->with('success', 'Locker details updated successfully!');
}

    public function finishRental($id)
    {
        // Find the rental record and include the locker data
        $rental = Rental::with('locker')->findOrFail($id);
        
        // Ensure only the owner of this rental can finish it
        if($rental->user_id !== auth()->id()){
            return back()->with('error', 'Unauthorized access.');
        }

        // 1. Update rental status
        $rental->update(['status' => 'Completed']);

        // 2. Update locker status back to Available
        $rental->locker->update([
            'status' => 'Available',
            'door_action' => 'COMPLETED'
            ]);

        // --- NEW: RECORD ACTIVITY FOR HOME DASHBOARD ---
        \App\Models\Notification::create([
            'user_id' => auth()->id(),
            'title' => 'Rental Completed',
            'message' => 'You have finished using Locker #' . $rental->locker->locker_code . '. Thank you!',
            'type' => 'Action',
            'is_read' => 0
        ]);

        return redirect('/home')->with('success', 'Thank you! Your locker is now available for others.');
    }

    // FUNCTION 1: SEND TO TOYYIBPAY (PENALTY)
    public function processPenalty(Request $request)
    {
        $rental_id = $request->rental_id;

        // 1. Get the rental record with locker data
        $rental = Rental::with('locker')->find($rental_id);
        
        // Ensure the locker exists and is actually overdue
        if (!$rental || $rental->status != 'Overdue') {
            return redirect('/home')->with('error', 'Locker is not overdue or record not found.');
        }

        // 2. DYNAMIC PENALTY CALCULATION LOGIC
        // Calculate the total overdue minutes from the end_time to now
        $endTime = \Carbon\Carbon::parse($rental->end_time);
        $overdueMinutes = $endTime->diffInMinutes(now());

        // Set a minimum of 1 minute if it's barely overdue
        if ($overdueMinutes < 1) {
             $overdueMinutes = 1;
        }

        // Calculate 15-minute blocks (ceil = round up. e.g., 20 mins late = 2 blocks)
        $blocks = ceil($overdueMinutes / 15);

        // Determine penalty rate per block based on locker size
        $ratePerBlock = 0;
        switch (strtoupper($rental->locker->size)) {
            case 'SMALL':
                $ratePerBlock = 1.50; // RM1.50 per 15 minutes
                break;
            case 'MEDIUM':
                $ratePerBlock = 2.50; // RM2.50 per 15 minutes
                break;
            case 'LARGE':
                $ratePerBlock = 3.50; // RM3.50 per 15 minutes
                break;
            default:
                $ratePerBlock = 2.50; // Default rate if size is unknown
        }

        // Calculate total penalty amount
        $totalPenaltyAmount = $blocks * $ratePerBlock;

        // 3. Find or Create Penalty Record
        $penalty = Penalty::where('rental_id', $rental_id)
                          ->where('status', 'Pending')
                          ->first();

        if ($penalty) {
            // If penalty record exists, update it with the latest price and minutes
            $penalty->update([
                'overstay_minutes' => $overdueMinutes,
                'penalty_amount'   => $totalPenaltyAmount,
            ]);
        } else {
            // Create a new penalty record
            $penalty = Penalty::create([
                'user_id'          => $rental->user_id,
                'rental_id'        => $rental->id,
                'overstay_minutes' => $overdueMinutes,
                'penalty_amount'   => $totalPenaltyAmount,
                'status'           => 'Pending',
            ]);
        }

        // 4. ToyyibPay Information
        $userSecretKey = env('TOYYIBPAY_SECRET'); 
        $categoryCode = env('TOYYIBPAY_CATEGORY'); 

        $billAmount = $penalty->penalty_amount * 100; // Multiply by 100 to convert to cents
        
        $billReturnUrl = url('/penalty/return?penalty_id=' . $penalty->id);

        // 5. Call ToyyibPay API
        $response = Http::asForm()->post(env('TOYYIBPAY_URI') . 'index.php/api/createBill', [
            'userSecretKey' => $userSecretKey,
            'categoryCode' => $categoryCode,
            'billName' => 'Penalty Locker #' . $rental->locker->locker_code,
            'billDescription' => 'Penalty for ' . $overdueMinutes . ' minutes overdue',
            'billPriceSetting' => 1,
            'billPayorInfo' => 1,
            'billAmount' => $billAmount,
            'billReturnUrl' => $billReturnUrl,
            'billExternalReferenceNo' => 'PENALTY-' . $penalty->id,
            'billTo' => auth()->user()->username ?? auth()->user()->name,
            'billEmail' => auth()->user()->email ?? 'user@example.com',
            'billPhone' => '0123456789',
            'billSplitPayment' => 0,
            'billPaymentChannel' => '0',
            'billChargeToCustomer' => 1,
        ]);

        $result = $response->json();

        // 6. Redirect user to the ToyyibPay payment page
        if (isset($result[0]['BillCode'])) {
            $billCode = $result[0]['BillCode'];
            return redirect(env('TOYYIBPAY_URI') . $billCode);
        }

        // If Failed to connect to ToyyibPay
        return back()->with('error', 'Failed to connect to ToyyibPay. Please check your .env file.');
    }

    // ==========================================
    // FUNCTION 2: AFTER RETURNING FROM TOYYIBPAY
    // ==========================================
    // Process actions after user returns from settling an overstay penalty fine
    public function penaltyReturn(Request $request)
    {
        $penalty_id = $request->penalty_id;
        $status_id = $request->status_id; // Status 1 = Success, 3 = Failed

        if ($status_id == 1) { // Payment Successful
            $penalty = Penalty::find($penalty_id);
            
            if ($penalty) {
                // 1. Update penalty status to Paid
                $penalty->update(['status' => 'Paid']);

                // Log the payment activity
                \App\Models\AuditLog::record('Payment', 'Successful penalty payment for Locker #' . $penalty->rental->locker->locker_code);

                // 2. Reactivate the rental and extend time by 15 minutes for item retrieval
                $rental = $penalty->rental;
                if ($rental) {
                    $rental->update([
                        'status' => 'Active',
                        'end_time' => now()->addMinutes(15) 
                    ]);
                    
                    // IOT TRIGGER: Tell the ESP32 microcontroller to open the door immediately upon penalty clearance
                    $rental->locker->update(['door_action' => 'OPEN']);
                }

                // --- NEW IN-APP NOTIFICATION ALERT SYSTEM ---
                // 3. Generate an alert in the user's notification feed
                \App\Models\Notification::create([
                    'user_id' => $penalty->user_id,
                    'title' => 'Penalty Cleared',
                    'message' => 'Your penalty payment of RM' . number_format($penalty->penalty_amount, 2) . ' for Locker #' . $rental->locker->locker_code . ' was successful. Locker unlocked for 15 minutes.',
                    'type' => 'Penalty',
                    'is_read' => 0
                ]);
                // ---------------------------------------------

                return redirect('/home')->with('success', 'Penalty cleared successfully! Your locker has been unlocked.'); 
            }
        }

        // If payment failed or was cancelled
        return redirect('/home')->with('error', 'Penalty payment failed or was cancelled. Your locker remains securely locked.');
    }

    // ==========================================
    // EXTEND FUNCTION 1: DISPLAY TIME SELECTION PAGE
    // ==========================================
    public function extendPage()
    {
        // Find only currently active rentals
        $activeRental = Rental::with('locker')
            ->where('user_id', auth()->id())
            ->where('status', 'Active')
            ->first();

        if (!$activeRental) {
            return redirect('/home')->with('error', 'You have no active locker to extend. Please pay the penalty if your locker time has expired.');
        }

        return view('user.rentals.extend', compact('activeRental'));
    }

    // ==========================================
    // EXTEND FUNCTION 2: SEND TO TOYYIBPAY
    // ==========================================
    public function processExtend(Request $request)
    {
        $request->validate([
            'rental_id' => 'required',
            'extend_hours' => 'required|numeric|min:1'
        ]);

        $rental = Rental::with('locker')->findOrFail($request->rental_id);
        $extendHours = (int) $request->extend_hours;
        
        // Calculate the amount to pay (Hourly Rate x Additional Hours)
        $totalPrice = $rental->locker->rate * $extendHours;

        // Create a new Payment record for this extension
        $payment = new Payment();
        $payment->rental_id = $rental->id;
        $payment->user_id = auth()->id();
        $payment->locker_id = $rental->locker_id;
        $payment->amount = $totalPrice;
        $payment->payment_status = 'Pending';
        $payment->save();

        // Call ToyyibPay API
        $userSecretKey = env('TOYYIBPAY_SECRET'); 
        $categoryCode = env('TOYYIBPAY_CATEGORY'); 
        $billAmount = $totalPrice * 100; // Convert to cents
        
        // Send payment_id and additional hours to the return URL
        $billReturnUrl = url('/extend/return?payment_id=' . $payment->id . '&hours=' . $extendHours);

        $response = Http::asForm()->post(env('TOYYIBPAY_URI') . 'index.php/api/createBill', [
            'userSecretKey' => $userSecretKey,
            'categoryCode' => $categoryCode,
            'billName' => 'Extend Locker #' . $rental->locker->locker_code,
            'billDescription' => 'Extend time for ' . $extendHours . ' hours',
            'billPriceSetting' => 1,
            'billPayorInfo' => 1,
            'billAmount' => $billAmount,
            'billReturnUrl' => $billReturnUrl,
            'billExternalReferenceNo' => 'EXT-' . $payment->id,
            'billTo' => auth()->user()->username ?? auth()->user()->name,
            'billEmail' => auth()->user()->email ?? 'user@example.com',
            'billPhone' => '0123456789',
            'billChargeToCustomer' => 1,
        ]);

        $result = $response->json();

        if (isset($result[0]['BillCode'])) {
            $billCode = $result[0]['BillCode'];
            $payment->update(['bill_code' => $billCode]);
            return redirect(env('TOYYIBPAY_URI') . $billCode);
        }

        return back()->with('error', 'Failed to connect to ToyyibPay.');
    }

    // ==========================================
    // EXTEND FUNCTION 3: RETURN FROM TOYYIBPAY
    // ==========================================
    public function extendReturn(Request $request)
    {
        $status_id = $request->status_id; 
        $payment_id = $request->payment_id;
        $extend_hours = (int) $request->hours;
        $transaction_id = $request->transaction_id;

        $payment = Payment::find($payment_id);

        if ($payment && $status_id == 1) { // If successfully paid
            // 1. Update payment status
            $payment->update([
                'payment_status' => 'Paid',
                'transaction_id' => $transaction_id,
                'paid_at' => now(),
            ]);
            \App\Models\AuditLog::record('Payment', 'Successful time extension payment for Locker #' . $payment->rental->locker->locker_code);

            // 2. Add time to the existing end_time!
            $rental = Rental::find($payment->rental_id);
            if ($rental) {
                // Parse the existing time and add hours
                $currentEndTime = \Carbon\Carbon::parse($rental->end_time);
                $newEndTime = $currentEndTime->addHours($extend_hours);
                
                $rental->update(['end_time' => $newEndTime]);
            }

            return redirect('/receipt/' . $payment->id)->with('success', 'Time extended successfully!');
        }

        // If cancel or fail
        if ($payment) {
            $payment->update(['payment_status' => 'Failed']);
        }
        return redirect('/home')->with('error', 'Payment failed. Time was not extended.');
    }

    // Receipt
    public function showReceipt($payment_id)
    {
        // 1. Take payment data with rent info, Locker and User
        $payment = Payment::with(['rental.locker', 'user'])->findOrFail($payment_id);

        // 2. Make sure payment is 'Paid'
        if ($payment->payment_status !== 'Paid') {
            return redirect('/home')->with('error', 'A receipt is not available yet for this payment.');
        }

        // 3. Check if receipt record exists, if not, create new one
        $receipt = Receipt::firstOrCreate(
            ['payment_id' => $payment->id],
            ['receipt_number' => 'KV-' . strtoupper(Str::random(6)) . '-' . str_pad($payment->id, 3, '0', STR_PAD_LEFT)]
        );

        return view('user.billing.receipt', compact('payment', 'receipt'));
    }

    // ==========================================
    // FUNCTION PAYMENT HISTORY
    // ==========================================
    public function paymentHistory()
    {
        $userId = auth()->id();

        // 1. Calculate the total amount spent (Status = Paid)
        $totalSpent = Payment::where('user_id', $userId)
                             ->where('payment_status', 'Paid')
                             ->sum('amount');

        // 2. Get the payment history list along with Locker data
        $payments = Payment::with('rental.locker')
                           ->where('user_id', $userId)
                           ->where('payment_status', 'Paid')
                           ->orderBy('paid_at', 'desc') // Sort by the latest date
                           ->get();

        return view('user.billing.history', compact('totalSpent', 'payments'));
    }

    public function applyVoucher(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $voucher = \App\Models\Voucher::where('code', $request->code)->first();

        // 1. Check if the code exists
        if (!$voucher) {
            return back()->with('error', 'Invalid voucher code.');
        }

        // 2. Check if still valid (Using the function in the Model earlier)
        if (!$voucher->isValid()) {
            return back()->with('error', 'This voucher has expired or the quota has run out.');
        }

        // 3. Save the discount in the session so we can deduct the price later
        session()->put('applied_voucher', [
            'code' => $voucher->code,
            'discount' => $voucher->discount_amount
        ]);

        \App\Models\AuditLog::record('Rental', 'Have redeemed voucher: ' . $voucher->code);

        return back()->with('success', 'Voucher successfully applied!');
    }

    // Function to remove voucher
    public function removeVoucher()
    {
        // Delete voucher information from memory (session)
        session()->forget('applied_voucher');

        // Return the user to the booking page with a message
        return back()->with('success', 'Voucher has been successfully removed.');
    }

    // MANUAL UNLOCK FUNCTION (FROM DASHBOARD)
    public function unlockLocker($id)
    {
        // Find the active rental belonging to the user
        $rental = Rental::with('locker')
                        ->where('id', $id)
                        ->where('user_id', auth()->id())
                        ->firstOrFail();

        // Ensure the rental status is still active
        if ($rental->status === 'Active') {
            
            // IOT TRIGGER (DIRECT ASSIGNMENT): Force the database to save the OPEN status
            $locker = $rental->locker;
            $locker->door_action = 'OPEN';
            $locker->save();
            
            // --- NEW: RECORD ACTIVITY FOR HOME DASHBOARD ---
            \App\Models\Notification::create([
                'user_id' => auth()->id(),
                'title' => 'Locker Unlocked',
                'message' => 'You have manually unlocked Locker #' . $locker->locker_code . ' from the dashboard.',
                'type' => 'Action',
                'is_read' => 0
            ]);
            
            return back()->with('success', 'Success! The locker is being opened. Please pull your locker door now.');
        }

        return back()->with('error', 'Failed to open the locker. Make sure your rental is still active.');
    }

    // ==========================================
    // ADMIN OVERRIDE: FORCE UNLOCK LOCKER
    // ==========================================
    public function adminUnlock($id)
    {
        // 1. Find the physical locker by its ID
        $locker = Locker::findOrFail($id);

        // 2. IOT TRIGGER (DIRECT OVERRIDE): Force the door_action to OPEN for the ESP32
        $locker->update(['door_action' => 'OPEN']);

        // 3. Record this action in the Audit Log for security tracking
        \App\Models\AuditLog::record('Admin Override', 'Admin forcefully unlocked Locker #' . $locker->locker_code);

        // 4. Return to the admin page with a success message
        return redirect()->back()->with('success', 'Admin Override Successful! Locker #' . $locker->locker_code . ' is opening.');
    }
/**
 * Display the form to edit locker prices.
 */
public function editPricing()
{
    // Retrieve current prices from the lockers table.
    // We select distinct sizes and their rates, then key them by size for easy access in the view.
    $rates = Locker::select('size', 'rate')
                    ->distinct()
                    ->get()
                    ->keyBy('size');

    return view('admin.lockers.pricing', compact('rates'));
}

/**
 * Update the prices for locker types.
 */
public function updatePricing(Request $request)
{
    // Validate the input: ensure Small, Medium, and Large prices are provided and are numeric.
    $request->validate([
        'rates.Small'  => 'required|numeric',
        'rates.Medium' => 'required|numeric',
        'rates.Large'  => 'required|numeric',
    ]);

    // Loop through the submitted rates array and update the lockers in the database.
    // It updates all lockers that match the specific size.
    foreach ($request->rates as $size => $rate) {
        Locker::where('size', $size)->update(['rate' => $rate]);
    }

    // Redirect back with a success message.
    return redirect()->back()->with('success', 'Prices for all locker types have been updated!');

}
    // ADMIN OVERRIDE: FORCE RESET TO AVAILABLE
    public function forceAvailable($id)
    {
        // 1. Cari loker fizikal berdasarkan ID
        $locker = Locker::findOrFail($id);

        // 2. Cari sebarang penyewaan (Rental) yang masih tersangkut (Active/Overdue) pada loker ini
        $activeRental = Rental::where('locker_id', $id)
                            ->whereIn('status', ['Active', 'Overdue'])
                            ->first();

        // 3. Jika ada penyewaan tersangkut, paksa ia tamat (Completed)
        if ($activeRental) {
            $activeRental->update(['status' => 'Completed']);
        }

        // 4. Ubah status loker kembali kepada Available dan buang sebarang tempahan (reserved)
        $locker->update([
            'status' => 'Available',
            'reserved_until' => null
        ]);

        // 5. Rekodkan tindakan ini di dalam Audit Log (Untuk keselamatan)
        \App\Models\AuditLog::record('Admin Override', 'Admin forcefully reset Locker #' . $locker->locker_code . ' to Available and terminated its active rental.');

        // 6. Kembali ke halaman Admin dengan mesej berjaya
        return redirect()->back()->with('success', 'Locker #' . $locker->locker_code . ' has been forcefully reset to Available.');
    }
    // API FOR ESP32 (HARDWARE TRIGGER)
    public function updateHardwareStatus(Request $request)
    {
        try {
            $lockerCode = $request->input('locker_code');
            $doorStatus = $request->input('door_status');

            $locker = Locker::where('locker_code', $lockerCode)->first();

            if (!$locker) {
                return response()->json(['status' => 'error', 'message' => 'Locker not found'], 404);
            }

            if ($doorStatus === 'CLOSED') {
                $rental = Rental::where('locker_id', $locker->id)
                                ->whereIn('status', ['Active', 'Overdue'])
                                ->first();

                if ($rental) {
                    \App\Models\Notification::create([
                        'user_id' => $rental->user_id,
                        'title' => 'Locker Locked',
                        'message' => 'Locker #' . $locker->locker_code . ' has been securely locked.',
                        'type' => 'Action',
                        'is_read' => 0
                    ]);
                }
            }

            return response()->json(['status' => 'success', 'message' => 'Hardware status updated and recorded successfully'], 200);

        } catch (\Exception $e) {
            // TANGKAP ERROR DAN HANTAR KE ESP32
            return response()->json([
                'status' => 'error', 
                'message' => 'Laravel Error: ' . $e->getMessage(),
                'line' => $e->getLine()
            ], 500);
        }
    }
}
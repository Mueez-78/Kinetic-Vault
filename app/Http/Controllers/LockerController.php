<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Locker;
use Illuminate\Support\Facades\Http; //For Toyyibpay
use App\Models\Rental;
use App\Models\Payment;
use App\Models\Penalty;
use App\Models\Receipt;
use Illuminate\Support\Str;

class LockerController extends Controller
{
    public function index(Request $request)
    {
        // Start empty query
        $query = Locker::query();

        // 1. Jika pengguna menaip di ruangan Search (mencari Location)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            // Cari di mana location menyerupai perkataan yang ditaip
            $query->where('location', 'LIKE', '%' . $searchTerm . '%');
        }

        // 2. Jika pengguna klik pada butang saiz (Filter)
        if ($request->filled('size') && $request->size != 'All') {
            // Cari loker yang saiznya sama persis
            $query->where('size', $request->size);
        }

        // Dapatkan semua loker yang menepati syarat di atas
        $lockers = $query->get();

        // Kira jumlah untuk Summary Cards
        $totalAvailable = Locker::where('status', 'Available')->count();
        $totalMaintenance = Locker::where('status', 'Maintenance')->count();
        $totalOccupied = Locker::where('status', 'Occupied')->count(); // Jika ada

        // Hantar data ke fail index.blade.php
        return view('user.locker.index', compact('lockers', 'totalAvailable', 'totalMaintenance', 'totalOccupied'));
    }

    // Fungsi untuk memaparkan senarai loker di Dashboard Admin
    public function adminIndex()
    {
        // Ambil semua data loker dari database, susun dari yang terbaru
        $lockers = Locker::latest()->get(); 

        // Kira jumlah untuk Summary Cards Admin
        $totalLockers = Locker::count();
        $totalAvailable = Locker::where('status', 'Available')->count();
        $totalOccupied = Locker::where('status', 'Occupied')->count();
        $totalMaintenance = Locker::where('status', 'Maintenance')->count();

        // Hantar data-data ini ke fail admin/lockers/index.blade.php
        return view('admin.lockers.index', compact('lockers', 'totalLockers', 'totalAvailable', 'totalOccupied', 'totalMaintenance'));
    }

    // Fungsi untuk simpan loker baru dari Admin
    public function store(Request $request)
    {
        // 1. Semak (Validate) data yang dimasukkan
        $validated = $request->validate([
            'locker_code' => 'required|unique:lockers,locker_code', 
            'size'        => 'required',
            'location'    => 'required',
            'hourly_rate' => 'required|numeric',
        ]);

        // 2. Simpan ke dalam database menggunakan Model
        Locker::create([
            'locker_code' => $validated['locker_code'],
            'size'        => $validated['size'],
            'location'    => $validated['location'],
            'hourly_rate' => $validated['hourly_rate'],
            'status'      => 'Available', // Set lalai kepada Available
        ]);

        // 3. Kembali ke halaman admin loker dengan mesej
        return redirect('/admin/lockers')->with('success', 'New locker added successfully!');
    }

    // Fungsi untuk menukar status Maintenance
    public function toggleMaintenance($id)
    {
        $locker = Locker::findOrFail($id);
        
        // Semak: Jika loker sedang Maintenance, tukar kembali ke Available. 
        // Jika tidak, tukar statusnya kepada Maintenance.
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

    // Fungsi untuk padam loker dari database
    public function destroy($id)
    {
        $locker = Locker::findOrFail($id);
        $locker->delete();

        return redirect()->back()->with('success', 'Locker removed successfully!');
    }

    // Fungsi untuk paparkan halaman Booking pengguna
    public function booking(Request $request)
    {
        // Tangkap 'locker_id' dari URL (cth: /booking?locker_id=A01)
        // dan cari loker tersebut dalam pangkalan data
        $locker = Locker::where('locker_code', $request->locker_id)->firstOrFail();
        
        // Hantar data loker yang dijumpai ke halaman booking
        return view('user.locker.booking', compact('locker'));
    }

    // Fungsi untuk memaparkan halaman Checkout
    public function checkout(Request $request)
    {
        // Cari loker berdasarkan locker_id yang dihantar
        $locker = Locker::where('locker_code', $request->locker_id)->firstOrFail();
        
        // Tangkap masa dan jumlah harga dari borang
        $duration = (int) $request->duration; //ADD int for laravel in process payment
        $totalPrice = $request->total_price;

        // Hantar ketiga-tiga data ini ke paparan checkout
        return view('user.billing.checkout', compact('locker', 'duration', 'totalPrice'));
    }

    // Fungsi untuk simpan database & panggil ToyyibPay
    public function processPayment(Request $request)
    {
        // 1. Dapatkan maklumat loker
        $locker = Locker::where('locker_code', $request->locker_id)->firstOrFail();
        $duration = $request->duration;
        $totalPrice = $request->total_price;

        // 2. Simpan rekod Rental (Status: Pending)
        $rental = new Rental();
        $rental->user_id = auth()->id();
        $rental->locker_id = $locker->id;
        $rental->status = 'Pending';
        $rental->start_time = now();
        $rental->end_time = now()->addHours((int)$duration);//Add int also for avoid laravel error
        $rental->save();

        // 3. Simpan rekod Payment (Status: Pending)
        $payment = new Payment();
        $payment->rental_id = $rental->id;
        $payment->user_id = auth()->id();
        $payment->locker_id = $locker->id;
        $payment->amount = $totalPrice;
        $payment->payment_status = 'Pending';
        $payment->save();

        // 4. Panggil API ToyyibPay untuk hasilkan Bil
        $response = Http::asForm()->post(env('TOYYIBPAY_URI') . 'index.php/api/createBill', [
            'userSecretKey' => env('TOYYIBPAY_SECRET'),
            'categoryCode' => env('TOYYIBPAY_CATEGORY'),
            'billName' => 'Locker Rental #' . $locker->locker_code,
            'billDescription' => 'Rental for ' . $duration . ' hours',
            'billPriceSetting' => 1,
            'billPayorInfo' => 1,
            'billAmount' => $totalPrice * 100, // ToyyibPay baca dalam unit sen (RM2 = 200 sen)
            'billReturnUrl' => url('/payment/return'), // URL lepas pengguna siap bayar (kita hantar balik ke senarai loker dulu)
            'billCallbackUrl' => url('/api/payment/callback'), // URL untuk ToyyibPay hantar notis "Berjaya"
            'billExternalReferenceNo' => $payment->id, // Rujukan ID Payment kita
            'billTo' => auth()->user()->name,
            'billEmail' => auth()->user()->email,
            'billPhone' => '0123456789', // Boleh tukar ambil nombor telefon user dalam database kalau ada
        ]);

        $bill = $response->json();
       //dd($bill);

        // 5. Semak jika bil berjaya dicipta
        if (isset($bill[0]['BillCode'])) {
            $billCode = $bill[0]['BillCode'];

            // Kemaskini bill_code dalam database Payment kita
            $payment->update(['bill_code' => $billCode]);

            // Bawa pengguna (Redirect) ke skrin bayaran ToyyibPay Sandbox
            return redirect(env('TOYYIBPAY_URI') . $billCode);
        }

        return back()->with('error', 'Gagal berhubung dengan sistem pembayaran.');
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
                        'door_action' => 'OPEN' //  IOT TRIGGER: Tells ESP32 to unlock the locker unit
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

                // Redirect back to the locker view with an error message
                return redirect('/lockers')->with('error', 'Payment failed or was cancelled.');
            }
        }

        // Redirect if the payment record cannot be matched
        return redirect('/lockers')->with('error', 'Payment record not found.');
    }

    //Edit Locker (ADMIN)
    public function update(Request $request, $id)
    {
        // data validation
        $request->validate([
            'locker_code' => 'required|string|max:255',
            'size' => 'required|string',
            'location' => 'required|string|max:255',
            'hourly_rate' => 'required|numeric|min:0',
        ]);

        // Find locker in database
        $locker = Locker::findOrFail($id);

        // update data
        $locker->update([
            'locker_code' => $request->locker_code,
            'size' => $request->size,
            'location' => $request->location,
            'hourly_rate' => $request->hourly_rate,
        ]);

        // Back to page with successful message
        return redirect()->back()->with('success', 'Locker details updated successfully!');
    }

    public function finishRental($id)
{
    $rental = Rental::findOrFail($id);
    
    // Pastikan hanya owner sewaan ini yang boleh tamatkan
    if($rental->user_id !== auth()->id()){
        return back()->with('error', 'Unauthorized access.');
    }

    // 1. Kemaskini status sewaan
    $rental->update(['status' => 'Completed']);

    // 2. Kemaskini status loker jadi Available semula
    $rental->locker->update(['status' => 'Available']);

    return redirect('/home')->with('success', 'Thank you! Your locker is now available for others.');
}

/// ==========================================
    // FUNGSI 1: HANTAR KE TOYYIBPAY (DENDA)
    // ==========================================
    public function processPenalty(Request $request)
    {
        $rental_id = $request->rental_id;

        // 1. Cari rekod denda yang belum dibayar
        $penalty = Penalty::where('rental_id', $rental_id)
                          ->where('status', 'Pending')
                          ->first();

        // 2. BACKUP KUKUH: Jika bil denda tiada dalam database, kita terus CIPTA SEKARANG!
        if (!$penalty) {
            $rental = Rental::find($rental_id);
            
            // Pastikan loker tersebut memang patut didenda (Overdue)
            if ($rental && $rental->status == 'Overdue') {
                $penalty = Penalty::create([
                    'user_id'          => $rental->user_id,
                    'rental_id'        => $rental->id,
                    'overstay_minutes' => 0,
                    'penalty_amount'   => 5.00,
                    'status'           => 'Pending',
                ]);
            } else {
                return redirect('/home')->with('error', 'Loker tidak lebih masa atau rekod tidak dijumpai.');
            }
        }

        // 3. Maklumat ToyyibPay (GUNA NAMA .ENV AWAK YANG SEBENAR)
        $userSecretKey = env('TOYYIBPAY_SECRET'); 
        $categoryCode = env('TOYYIBPAY_CATEGORY'); 

        $billAmount = $penalty->penalty_amount * 100; // Darab 100 untuk tukar ke sen
        
        $billReturnUrl = url('/penalty/return?penalty_id=' . $penalty->id);

        // 4. Panggil API ToyyibPay
        $response = Http::asForm()->post(env('TOYYIBPAY_URI') . 'index.php/api/createBill', [
            'userSecretKey' => $userSecretKey,
            'categoryCode' => $categoryCode,
            'billName' => 'Locker Penalty',
            'billDescription' => 'Penalty payment for overdue locker',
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

        // 5. Bawa pengguna ke halaman bayaran ToyyibPay
        if (isset($result[0]['BillCode'])) {
            $billCode = $result[0]['BillCode'];
            // Guna env uri awak yang betul
            return redirect(env('TOYYIBPAY_URI') . $billCode);
        }

        // Jika Gagal (Ini punca ia patah balik tadi!)
        return back()->with('error', 'Gagal berhubung dengan ToyyibPay. Sila semak fail .env anda.');
    }

    // ==========================================
    // FUNGSI 2: SELEPAS BALIK DARI TOYYIBPAY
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
                    
                    //  IOT TRIGGER: Tell the ESP32 microcontroller to open the door immediately upon penalty clearance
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
    // FUNGSI EXTEND 1: PAPAR HALAMAN PILIH MASA
    // ==========================================
    public function extendPage()
    {
        // Cari sewaan yang sedang aktif sahaja
        $activeRental = Rental::with('locker')
            ->where('user_id', auth()->id())
            ->where('status', 'Active')
            ->first();

        if (!$activeRental) {
            return redirect('/home')->with('error', 'Anda tiada loker aktif untuk dilanjutkan masa. Sila bayar denda jika loker anda telah tamat masa.');
        }

        return view('user.rentals.extend', compact('activeRental'));
    }

    // ==========================================
    // FUNGSI EXTEND 2: HANTAR KE TOYYIBPAY
    // ==========================================
    public function processExtend(Request $request)
    {
        $request->validate([
            'rental_id' => 'required',
            'extend_hours' => 'required|numeric|min:1'
        ]);

        $rental = Rental::with('locker')->findOrFail($request->rental_id);
        $extendHours = (int) $request->extend_hours;
        
        // Kira jumlah perlu dibayar (Kadar Jam x Jumlah Jam Tambahan)
        $totalPrice = $rental->locker->hourly_rate * $extendHours;

        // Cipta rekod Payment baharu untuk sambungan ini
        $payment = new Payment();
        $payment->rental_id = $rental->id;
        $payment->user_id = auth()->id();
        $payment->locker_id = $rental->locker_id;
        $payment->amount = $totalPrice;
        $payment->payment_status = 'Pending';
        $payment->save();

        // Panggil API ToyyibPay
        $userSecretKey = env('TOYYIBPAY_SECRET'); 
        $categoryCode = env('TOYYIBPAY_CATEGORY'); 
        $billAmount = $totalPrice * 100; // Tukar ke sen
        
        // Hantar payment_id dan jumlah jam tambahan ke return URL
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

        return back()->with('error', 'Gagal berhubung dengan ToyyibPay.');
    }

    // ==========================================
    // FUNGSI EXTEND 3: BALIK DARI TOYYIBPAY
    // ==========================================
    public function extendReturn(Request $request)
    {
        $status_id = $request->status_id; 
        $payment_id = $request->payment_id;
        $extend_hours = (int) $request->hours;
        $transaction_id = $request->transaction_id;

        $payment = Payment::find($payment_id);

        if ($payment && $status_id == 1) { // Jika berjaya dibayar
            // 1. Kemas kini status bayaran
            $payment->update([
                'payment_status' => 'Paid',
                'transaction_id' => $transaction_id,
                'paid_at' => now(),
            ]);
            \App\Models\AuditLog::record('Payment', 'Successful time extension payment for Locker #' . $payment->rental->locker->locker_code);

            // 2. Tambah masa pada end_time yang sedia ada!
            $rental = Rental::find($payment->rental_id);
            if ($rental) {
                // Parse masa sedia ada dan tambahkan jam
                $currentEndTime = \Carbon\Carbon::parse($rental->end_time);
                $newEndTime = $currentEndTime->addHours($extend_hours);
                
                $rental->update(['end_time' => $newEndTime]);
            }

            return redirect('/receipt/' . $payment->id)->with('success', 'Time extend success!');
        }

        // If cancel or fail
        if ($payment) {
            $payment->update(['payment_status' => 'Failed']);
        }
        return redirect('/home')->with('error', 'Payment failed. Time not continued.');
    }

    //Receipt
    public function showReceipt($payment_id)
{
    // 1. take payment data with rent info, Locker and User
    $payment = Payment::with(['rental.locker', 'user'])->findOrFail($payment_id);

    // 2. Make sure payment is 'Paid'
    if ($payment->payment_status !== 'Paid') {
        return redirect('/home')->with('error', 'A receipt is not available yet for this payment..');
    }

    // 3. Check if receipt record exist, if not, create new one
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

        // 1. Kira jumlah keseluruhan yang telah dibelanjakan (Status = Paid)
        $totalSpent = Payment::where('user_id', $userId)
                             ->where('payment_status', 'Paid')
                             ->sum('amount');

        // 2. Ambil senarai sejarah bayaran berserta data Loker
        $payments = Payment::with('rental.locker')
                           ->where('user_id', $userId)
                           ->where('payment_status', 'Paid')
                           ->orderBy('paid_at', 'desc') // Susun dari tarikh terbaru
                           ->get();

        return view('user.billing.history', compact('totalSpent', 'payments'));
    }

    public function applyVoucher(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $voucher = \App\Models\Voucher::where('code', $request->code)->first();

        // 1. Semak kalau kod wujud
        if (!$voucher) {
            return back()->with('error', 'Kod baucar tidak sah.');
        }

        // 2. Semak kalau masih valid (Guna fungsi dalam Model tadi)
        if (!$voucher->isValid()) {
            return back()->with('error', 'Baucar ini telah tamat tempoh atau kuota telah habis.');
        }

        // 3. Simpan diskaun dalam session supaya kita boleh tolak harga nanti
        session()->put('applied_voucher', [
            'code' => $voucher->code,
            'discount' => $voucher->discount_amount
        ]);

        \App\Models\AuditLog::record('Rental', 'Have redeemed voucher: ' . $voucher->code);

        return back()->with('success', 'Voucher successfully used!');
    }

    // Fungsi untuk membuang baucar
    public function removeVoucher()
    {
        // Padam maklumat baucar dari memori (session)
        session()->forget('applied_voucher');

        // Kembalikan pengguna ke halaman tempahan dengan mesej
        return back()->with('success', 'Voucher has been successfully removed.');
    }

    // ==========================================
    // MANUAL UNLOCK FUNCTION (FROM DASHBOARD)
    // ==========================================
    public function unlockLocker($id)
    {
        // Cari sewaan aktif milik pengguna
        $rental = Rental::with('locker')
                        ->where('id', $id)
                        ->where('user_id', auth()->id())
                        ->firstOrFail();

        // Pastikan status sewaan masih aktif
        if ($rental->status === 'Active') {
            
            // ⚡ IOT TRIGGER (DIRECT ASSIGNMENT): Paksa database simpan status OPEN
            $locker = $rental->locker;
            $locker->door_action = 'OPEN';
            $locker->save();
            
            return back()->with('success', 'Success! The locker is being opened. Please pull your locker door now..');
        }

        return back()->with('error', 'Failed to open the locker. Make sure your rental is still active.');
    }


}

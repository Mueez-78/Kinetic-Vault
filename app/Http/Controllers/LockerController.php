<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Locker;
use Illuminate\Support\Facades\Http; //For Toyyibpay
use App\Models\Rental;
use App\Models\Payment;

class LockerController extends Controller
{
    public function index(Request $request)
    {
        // Mulakan query kosong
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

    // Fungsi untuk memproses data selepas pengguna balik dari ToyyibPay
    public function paymentReturn(Request $request)
    {
        // ToyyibPay akan hantar parameter ini pada URL (Contoh: ?status_id=1&billcode=...)
        $status_id = $request->status_id; 
        $billcode = $request->billcode;
        $transaction_id = $request->transaction_id;

        // Cari rekod bayaran dalam database berdasarkan bill_code
        $payment = Payment::where('bill_code', $billcode)->first();

        if ($payment) {
            // status_id == 1 bermaksud bayaran BERJAYA (Success)
            if ($status_id == 1) { 
                // 1. Kemas kini database Payment: PAID
                $payment->update([
                    'payment_status' => 'Paid',
                    'transaction_id' => $transaction_id,
                    'paid_at' => now(),
                ]);

                // 2. Aktifkan loker dalam jadual Rentals
                $rental = Rental::find($payment->rental_id);
                if ($rental) {
                    $rental->update(['status' => 'Active']);
                }

                // 3. Tukar status Loker kepada Occupied
                $lockerToUpdate = Locker::find($payment->locker_id);
                if ($lockerToUpdate) {
                    $lockerToUpdate->update(['status' => 'Occupied']);
                }

                // 3. Redirect dengan mesej berjaya
                return redirect('/my-rentals')->with('success', 'Payment successful! Your locker is now active.');
            } 
            // Jika status_id selain 1 (contohnya 3), bermaksud bayaran GAGAL / BATAL (Failed)
            else {
                // 1. Kemas kini database Payment: FAILED
                $payment->update([
                    'payment_status' => 'Failed'
                ]);

                // 2. Redirect dengan mesej ralat
                return redirect('/lockers')->with('error', 'Pembayaran gagal atau dibatalkan.');
            }
        }

        // Jika rekod bil tidak wujud langsung
        return redirect('/lockers')->with('error', 'Rekod bayaran tidak dijumpai.');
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


}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Locker;
use App\Models\Rental;
use App\Models\Payment;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // 1. Calculate totals for the 4 Main Cards
        $totalLockers = Locker::count();
        $activeRentals = Rental::where('status', 'Active')->count();
        
        // Calculate today's revenue
        $todayRevenue = Payment::where('payment_status', 'Paid')
                               ->whereDate('created_at', Carbon::today())
                               ->sum('amount');
                               
        // --- UPDATED CODE: Count dynamic reports from database ---
        // Count reports that are still pending
        $openReports = \App\Models\IssueReport::where('status', 'pending')->count();
        // ---------------------------------------------------------

        // 2. Calculate for Utilization Bar
        $totalOccupied = Locker::where('status', 'Occupied')->count();
        $totalAvailable = Locker::where('status', 'Available')->count();
        $totalMaintenance = Locker::where('status', 'Maintenance')->count();

        // 3. Calculate percentages (Ensure no division by zero)
        $utilizationPercentage = $totalLockers > 0 ? round(($totalOccupied / $totalLockers) * 100) : 0;
        $availablePercentage = $totalLockers > 0 ? round(($totalAvailable / $totalLockers) * 100) : 0;
        $maintenancePercentage = $totalLockers > 0 ? round(($totalMaintenance / $totalLockers) * 100) : 0;

        // 4. Fetch the 4 latest audit logs for the dashboard view
        $recentActivities = \App\Models\AuditLog::with('user')->latest()->take(4)->get();

        // --- NEW ADDITION: Fetch unread notifications for Admin ---
        // Get all unread notifications assigned to the currently logged-in Admin
        $unreadNotis = \App\Models\Notification::where('user_id', auth()->id())
                                               ->where('is_read', 0)
                                               ->get();
        // -----------------------------------------------------------

        // 5. Send all this data to the view file
        return view('admin.dashboard', compact(
            'totalLockers', 'activeRentals', 'todayRevenue', 'openReports',
            'totalOccupied', 'totalAvailable', 'totalMaintenance',
            'utilizationPercentage', 'availablePercentage', 'maintenancePercentage',
            'recentActivities', 'unreadNotis' // Make sure 'unreadNotis' is here!
        ));
    }

    // FUNCTION USER MANAGEMENT (ADMIN)
    public function manageUsers()
{
    $users = \App\Models\User::where('role', 'user')->withCount('rentals')->latest()->get();
    
    $totalUsers = $users->count();
    $activeUsers = $users->where('status', 'active')->count();
    $suspendedUsers = $users->where('status', 'suspended')->count();

    return view('admin.users.index', compact('users', 'totalUsers', 'activeUsers', 'suspendedUsers'));
}

public function showUser($id)
{
    $user = \App\Models\User::with(['rentals.locker'])->findOrFail($id);
    return view('admin.users.show', compact('user'));
}

/*public function suspendUser($id)
{
    $user = \App\Models\User::findOrFail($id);
    $user->status = ($user->status === 'active') ? 'suspended' : 'active';
    $user->save();

    return back()->with('success', 'Status pengguna dikemaskini.');
}*/

    
    // FINANCE FUNCTION (ADMIN)
    public function finance()
    {
        // 1. Kira Jumlah Pendapatan (Total Revenue) dari pembayaran yang BERJAYA
        // Sila tukar 'amount' jika kolum harga awak bernama lain dalam database
        $totalRevenue = Payment::where('payment_status', 'Paid')->sum('amount');
        
        // 2. Kira Pendapatan dari Penalti (Jika ada jadual Penalty)
        // Kita anggap penalti yang dah dibayar mempunyai status 'Paid'
        $penaltyRevenue = \App\Models\Penalty::where('status', 'Paid')->sum('penalty_amount');
        
        // 3. Kira Pendapatan Sewaan (Total tolak Penalti)
        $rentalRevenue = $totalRevenue - $penaltyRevenue;

        // 4. Dapatkan 10 Transaksi Terkini berserta maklumat User
        $recentTransactions = Payment::with(['user'])
                                                 ->orderBy('created_at', 'desc')
                                                 ->take(10)
                                                 ->get();

        return view('admin.finance.index', compact(
            'totalRevenue', 
            'rentalRevenue', 
            'penaltyRevenue', 
            'recentTransactions'
        ));
    }

    // FUNGSI PENGURUSAN BAUCAR (ADMIN)
    // ==========================================
    public function manageVouchers()
    {
        $vouchers = \App\Models\Voucher::latest()->get();
        return view('admin.vouchers.index', compact('vouchers'));
    }

    public function storeVoucher(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:vouchers,code|max:20',
            'discount_amount' => 'required|numeric|min:0.5',
            'usage_limit' => 'required|integer|min:1',
            'expires_at' => 'required|date|after:today',
        ]);

        \App\Models\Voucher::create([
            'code' => strtoupper($request->code), // Pastikan kod sentiasa huruf besar
            'discount_amount' => $request->discount_amount,
            'usage_limit' => $request->usage_limit,
            'used_count' => 0,
            'expires_at' => $request->expires_at,
        ]);

        \App\Models\AuditLog::record('Admin Action', 'Creating a new voucher code: ' . strtoupper($request->code));

        return back()->with('success', 'New voucher successfully created!');
    }

    public function destroyVoucher($id)
    {
        \App\Models\Voucher::findOrFail($id)->delete();
        return back()->with('success', 'Voucher has been deleted.');
    }

    // AUDIT LOGS FUNCTION (ADMIN)
    public function auditLogs()
    {
        // Tarik semua log berserta maklumat user (jika ada), susun dari yang paling baru
        $logs = \App\Models\AuditLog::with('user')->latest()->get();
        
        return view('admin.audit-logs.index', compact('logs'));
    }

    public function suspendUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->status = $user->status === 'suspended' ? 'active' : 'suspended';
        $user->save();

        // --- TAMBAH KOD INI ---
       $action = $user->status === 'suspended' ? 'Suspended' : 'Reactivated';
        \App\Models\AuditLog::record('Admin Action', "$action account: " . $user->email);
        // -----------------------

        return back()->with('success', 'User status has been successfully updated.');
    }
}
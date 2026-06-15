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
        //  Calculate totals for the 4 Main Cards
        $totalLockers = Locker::count();
        $activeRentals = Rental::where('status', 'Active')->count();
        
        // Calculate today's revenue
        $todayRevenue = Payment::where('payment_status', 'Paid')
                               ->whereDate('created_at', Carbon::today())
                               ->sum('amount');
                               
        // Count reports that are still pending
        $openReports = \App\Models\IssueReport::where('status', 'pending')->count();

        // Calculate for Utilization Bar
        $totalOccupied = Locker::where('status', 'Occupied')->count();
        $totalAvailable = Locker::where('status', 'Available')->count();
        $totalMaintenance = Locker::where('status', 'Maintenance')->count();

        // Calculate percentages
        $utilizationPercentage = $totalLockers > 0 ? round(($totalOccupied / $totalLockers) * 100) : 0;
        $availablePercentage = $totalLockers > 0 ? round(($totalAvailable / $totalLockers) * 100) : 0;
        $maintenancePercentage = $totalLockers > 0 ? round(($totalMaintenance / $totalLockers) * 100) : 0;

        // Fetch the 4 latest audit logs
        $recentActivities = \App\Models\AuditLog::with('user')->latest()->take(4)->get();
        
        $unreadNotis = \App\Models\Notification::where('user_id', auth()->id())
                                               ->where('is_read', 0)
                                               ->get();

        // FETCH REAL-TIME IOT DATA FOR LOCKER 1 (NEW CODE)
        $locker1 = Locker::find(3); 
        

        //calculate the percentage.
        $batteryPercentage = 0;
        $hardwareStatus = 'Offline'; 

        if ($locker1 && $locker1->battery_voltage) {
            $voltage = $locker1->battery_voltage;
            
            // Formula to convert voltage to percentage (Adjust max/min based on your real battery)
            $maxVolts = 13.8;
            $minVolts = 10.5;
            
            $batteryPercentage = (($voltage - $minVolts) / ($maxVolts - $minVolts)) * 100;
            
            // Limit percentage between 0 and 100
            $batteryPercentage = max(0, min(100, round($batteryPercentage)));

            // If we have a voltage reading, it means the ESP32 recently sent data, so it's online
            $hardwareStatus = 'Online';
        }
        // -----------------------------------------------------------

        // Send all this data to the view file
        return view('admin.dashboard', compact(
            'totalLockers', 'activeRentals', 'todayRevenue', 'openReports',
            'totalOccupied', 'totalAvailable', 'totalMaintenance',
            'utilizationPercentage', 'availablePercentage', 'maintenancePercentage',
            'recentActivities', 'unreadNotis',
            'batteryPercentage', 'hardwareStatus' 
        ));
    }

    // FUNCTION USER MANAGEMENT (ADMIN)
    public function manageUsers()
    {

        $users = \App\Models\User::where('role', 'user')
                    ->with(['rentals.locker'])
                    ->withCount('rentals')
                    ->latest()
                    ->get();
        
        $totalUsers = $users->count();
        $activeUsers = $users->where('status', 'active')->count();
        $suspendedUsers = $users->where('status', 'suspended')->count();

        return view('admin.users.index', compact('users', 'totalUsers', 'activeUsers', 'suspendedUsers'));
    }

public function showUser($id)
{
    $user = \App\Models\User::with(['rentals.locker'])->findOrFail($id);
    return view('admin.users.detail', compact('user'));
}


    
    // FINANCE FUNCTION (ADMIN)
    public function finance()
    {
        // 1. Calculate Total Revenue from SUCCESSFUL payments
        // Please change 'amount' if your price column has a different name in the database
        $totalRevenue = Payment::where('payment_status', 'Paid')->sum('amount');
        
        // 2. Calculate Penalty Revenue (If there is a Penalty table)
        // We assume that paid penalties have a 'Paid' status
        $penaltyRevenue = \App\Models\Penalty::where('status', 'Paid')->sum('penalty_amount');
        
        // 3. Calculate Rental Revenue (Total minus Penalty)
        $rentalRevenue = $totalRevenue - $penaltyRevenue;

        // 4. Get the 10 Latest Transactions along with User information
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

    // VOUCHER MANAGEMENT FUNCTION (ADMIN)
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
            'code' => strtoupper($request->code), // Ensure the code is always uppercase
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
        // Fetch all logs along with user information (if any), sort from newest
        $logs = \App\Models\AuditLog::with('user')->latest()->get();
        
        return view('admin.audit-logs.index', compact('logs'));
    }

    public function suspendUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->status = $user->status === 'suspended' ? 'active' : 'suspended';
        $user->save();

       $action = $user->status === 'suspended' ? 'Suspended' : 'Reactivated';
        \App\Models\AuditLog::record('Admin Action', "$action account: " . $user->email);


        return back()->with('success', 'User status has been successfully updated.');
    }
}
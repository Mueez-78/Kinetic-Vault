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
        // 1. Kira jumlah untuk 4 Kotak Utama
        $totalLockers = Locker::count();
        $activeRentals = Rental::where('status', 'Active')->count();
        
        // Kira jumlah pendapatan hari ini
        $todayRevenue = Payment::where('payment_status', 'Paid')
                               ->whereDate('created_at', Carbon::today())
                               ->sum('amount');
                               
        $openReports = 0; // Set 0 dulu

        // 2. Kira untuk Bar Utilisation
        $totalOccupied = Locker::where('status', 'Occupied')->count();
        $totalAvailable = Locker::where('status', 'Available')->count();
        $totalMaintenance = Locker::where('status', 'Maintenance')->count();

        // 3. Kira peratusan (Pastikan tak bahagi dengan 0)
        $utilizationPercentage = $totalLockers > 0 ? round(($totalOccupied / $totalLockers) * 100) : 0;
        $availablePercentage = $totalLockers > 0 ? round(($totalAvailable / $totalLockers) * 100) : 0;
        $maintenancePercentage = $totalLockers > 0 ? round(($totalMaintenance / $totalLockers) * 100) : 0;

        // 4. Hantar semua data ini ke fail view
        return view('admin.dashboard', compact(
            'totalLockers', 'activeRentals', 'todayRevenue', 'openReports',
            'totalOccupied', 'totalAvailable', 'totalMaintenance',
            'utilizationPercentage', 'availablePercentage', 'maintenancePercentage'
        ));
    }
}
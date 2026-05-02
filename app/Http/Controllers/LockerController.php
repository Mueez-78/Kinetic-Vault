<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Locker;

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
        return view('user.locker.index', compact('lockers', 'totalAvailable', 'totalMaintenance'));
    }
}

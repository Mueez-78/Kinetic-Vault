<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rental;

class RentalController extends Controller
{
    public function index()
    {
       
        $activeRentals = Rental::with('locker')
            ->where('user_id', auth()->id())
            ->where('status', 'Active')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.rentals.index', compact('activeRentals'));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function index()
    {
       
        $settings = Setting::firstOrCreate(['id' => 1]);
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
{
    $settings = Setting::first();

    // Kemaskini table settings (buang auto_maintenance dari sini)
    $settings->update([
        'notify_new_reports' => $request->has('notify_new_reports'),
        'notify_payments' => $request->has('notify_payments'),
        'notify_hardware_offline' => $request->has('notify_hardware_offline'),
        'auto_unlock' => $request->has('auto_unlock'),
        'auto_penalty' => $request->has('auto_penalty'),
    ]);

    // PADAMKAN (atau komenkan) keseluruhan blok "3. Logik Automatik" 
    // kerana fungsi tersebut sudah tidak lagi digunakan.
    
    return back()->with('success', 'Settings updated successfully.');
}

public function toggleAllMaintenance(Request $request)
{
    // 1. Tentukan status sasaran
    // Kita check loker pertama untuk tahu status semasa (Maintenance atau Available)
    $firstLocker = \App\Models\Locker::first();
    
    if (!$firstLocker) return back()->with('error', 'No lockers found.');

    if ($firstLocker->status === 'Maintenance') {
        // Jika status Maintenance, tukar balik ke Available (hanya untuk yang Maintenance)
        \App\Models\Locker::where('status', 'Maintenance')->update(['status' => 'Available']);
        $msg = 'All maintenance lockers have been set to Available.';
    } else {
        // Jika status Available, tukar ke Maintenance (HANYA yang Available sahaja)
        // Loker yang 'Occupied' TIDAK AKAN DISENTUH
        \App\Models\Locker::where('status', 'Available')->update(['status' => 'Maintenance']);
        $msg = 'All available lockers have been set to Maintenance.';
    }

    return back()->with('success', $msg);
}
}
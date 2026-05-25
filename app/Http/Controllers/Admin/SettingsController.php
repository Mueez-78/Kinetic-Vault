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
    
    // Semak sama ada terdapat loker dalam status 'Available'
    // Jika ada yang available, bermakna kita nak "Set to Maintenance"
    $hasAvailable = \App\Models\Locker::where('status', 'Available')->exists();
    
    return view('admin.settings.index', compact('settings', 'hasAvailable'));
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
    $hasAvailable = \App\Models\Locker::where('status', 'Available')->exists();

    if ($hasAvailable) {
        // Tukar semua Available kepada Maintenance
        \App\Models\Locker::where('status', 'Available')->update(['status' => 'Maintenance']);
        $msg = 'All lockers are now in Maintenance.';
    } else {
        // Tukar semua Maintenance kembali kepada Available
        \App\Models\Locker::where('status', 'Maintenance')->update(['status' => 'Available']);
        $msg = 'All lockers are now Available.';
    }

    return back()->with('success', $msg);
}
}
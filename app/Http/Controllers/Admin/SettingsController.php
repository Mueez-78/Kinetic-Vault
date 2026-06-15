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
    
    // Check if there are lockers in 'Available' status
    // If there is an available locker, it means we want to "Set to Maintenance"
    $hasAvailable = \App\Models\Locker::where('status', 'Available')->exists();
    
    return view('admin.settings.index', compact('settings', 'hasAvailable'));
}

    public function update(Request $request)
{
    $settings = Setting::first();

    // Update settings table (remove auto_maintenance from here)
    $settings->update([
        'notify_new_reports' => $request->has('notify_new_reports'),
        'notify_payments' => $request->has('notify_payments'),
        'notify_hardware_offline' => $request->has('notify_hardware_offline'),
        'auto_unlock' => $request->has('auto_unlock'),
        'auto_penalty' => $request->has('auto_penalty'),
    ]);

    // DELETE (or comment out) the entire "3. Automatic Logic" block 
    // because that function is no longer used.
    
    return back()->with('success', 'Settings updated successfully.');
}

public function toggleAllMaintenance(Request $request)
{
    $hasAvailable = \App\Models\Locker::where('status', 'Available')->exists();

    if ($hasAvailable) {
        // Change all Available to Maintenance
        \App\Models\Locker::where('status', 'Available')->update(['status' => 'Maintenance']);
        $msg = 'All lockers are now in Maintenance.';
    } else {
        // Change all Maintenance back to Available
        \App\Models\Locker::where('status', 'Maintenance')->update(['status' => 'Available']);
        $msg = 'All lockers are now Available.';
    }

    return back()->with('success', $msg);
}
}
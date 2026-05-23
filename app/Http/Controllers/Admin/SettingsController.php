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

        
        $settings->update([
            'notify_new_reports' => $request->has('notify_new_reports'),
            'notify_payments' => $request->has('notify_payments'),
            'notify_hardware_offline' => $request->has('notify_hardware_offline'),
            'auto_unlock' => $request->has('auto_unlock'),
            'auto_penalty' => $request->has('auto_penalty'),
            'auto_maintenance' => $request->has('auto_maintenance'),
        ]);

        return back()->with('success', 'Settings updated successfully.');
    }
}
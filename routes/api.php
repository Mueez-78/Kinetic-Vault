<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Locker;


/**
 * 1. Fetch Locker Door Status
 */
Route::get('/locker-status/{id}', function ($id) {
    $locker = Locker::find($id);
    
    if (!$locker) {
        return response()->json([
            'status' => 'error',
            'message' => 'Locker not found'
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'data' => [
            'locker_id' => $locker->id,
            'action' => $locker->door_action,
            'locker_status' => strtoupper($locker->status)
        ]
    ], 200);
});


 //Reset Locker Door Status
Route::post('/locker-update/{id}', function (Request $request, $id) {
    $locker = Locker::find($id);
    
    if ($locker) {
        $locker->door_action = 'IDLE';
        $locker->save();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Hardware status successfully forced reset to IDLE'
        ], 200);
    }

    return response()->json([
        'status' => 'error',
        'message' => 'Locker not found'
    ], 404);
}); 
/**
 * Update Battery Status
 * Receive voltage data from ESP32 every 60 seconds.
 */
Route::post('/locker-battery/{id}', function (Illuminate\Http\Request $request, $id) {
    $locker = App\Models\Locker::find($id);
    
    if ($locker && $request->has('voltage')) {
        $locker->battery_voltage = $request->voltage;
        $locker->save();
        return response()->json(['status' => 'success']);
    }
    
    return response()->json(['status' => 'error'], 400);
});

//Receive Hardware Status (e.g., Door Closed from Reed Switch)
 
Route::post('/locker-hardware-status', [App\Http\Controllers\LockerController::class, 'updateHardwareStatus']);
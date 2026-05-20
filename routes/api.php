<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Locker;

/*
|--------------------------------------------------------------------------
| Kinetic-Vault IoT API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for the ESP32 microcontroller.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. No CSRF token is required.
|
*/

/**
 * 1. Fetch Locker Door Status
 * * The ESP32 microcontroller will ping this endpoint continuously (e.g., every 3 seconds) 
 * to verify if the locker door needs to be unlocked.
 * * @param int $id The unique identifier of the locker.
 * @return \Illuminate\Http\JsonResponse
 */
Route::get('/locker-status/{id}', function ($id) {
    $locker = Locker::find($id);
    
    if (!$locker) {
        return response()->json([
            'status' => 'error',
            'message' => 'Locker not found'
        ], 404);
    }

    // Returns the locker ID and the current command (e.g., 'OPEN', 'CLOSE', or 'IDLE')
    return response()->json([
        'status' => 'success',
        'data' => [
            'locker_id' => $locker->id,
            'action' => $locker->door_action 
        ]
    ], 200);
});
/**
 * 2. Reset Locker Door Status
 * The ESP32 will trigger this endpoint immediately after successfully opening the door.
 * This resets the status back to 'IDLE' to prevent continuous relay triggering.
 * @param int $id The unique identifier of the locker.
 * @return \Illuminate\Http\JsonResponse
 */
Route::post('/locker-update/{id}', function (Request $request, $id) {
    $locker = Locker::find($id);
    
    if ($locker) {
        // DIRECT ASSIGNMENT: This forces the database to save without checking $fillable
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
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification; // Pastikan kita panggil model Notification

class UserController extends Controller
{
    // Fungsi untuk memaparkan halaman Alert
    // Display the alerts page with user notifications
public function alerts()
{
    // Fetch all notifications for the logged-in user, ordered by latest
    $notifications = Notification::where('user_id', auth()->id())
                                     ->orderBy('created_at', 'desc')
                                     ->take(10) 
                                     ->get();

    // Count how many notifications are still unread (is_read = 0)
    $unreadCount = $notifications->where('is_read', 0)->count();

    return view('user.notification.index', compact('notifications', 'unreadCount'));
}

public function clearAll()
    {
        //Delete all notifications belonging to this user from the database
        Notification::where('user_id', auth()->id())->delete();

        return back()->with('success', 'All notifications have been cleared.');
    }

// Update all unread notifications to read status
public function markAllRead()
{
    Notification::where('user_id', auth()->id())
                ->where('is_read', 0)
                ->update(['is_read' => 1]);

    return back()->with('success', 'All notifications marked as read.');
}

public function markAsRead($id) // Pastikan parameter ini sama dengan {id} dalam route
{
    // Kerana primary key anda ialah 'noti_id', guna 'noti_id' untuk carian
    $notification = Notification::where('user_id', auth()->id())
                                ->where('noti_id', $id) 
                                ->first();

    if ($notification) {
        $notification->update(['is_read' => 1]);
        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
}
}
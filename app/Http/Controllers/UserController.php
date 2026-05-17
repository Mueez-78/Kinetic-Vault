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
                                 ->latest()
                                 ->get();

    // Count how many notifications are still unread (is_read = 0)
    $unreadCount = $notifications->where('is_read', 0)->count();

    return view('user.notification.index', compact('notifications', 'unreadCount'));
}

// Update all unread notifications to read status
public function markAllRead()
{
    Notification::where('user_id', auth()->id())
                ->where('is_read', 0)
                ->update(['is_read' => 1]);

    return back()->with('success', 'All notifications marked as read.');
}
}
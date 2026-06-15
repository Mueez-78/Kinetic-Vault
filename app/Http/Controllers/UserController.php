<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification; // Ensure we call the Notification model

class UserController extends Controller
{
    // Function to display the Alert page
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

public function markAsRead($id) // Ensure this parameter is the same as {id} in the route
{
    // Because your primary key is 'noti_id', use 'noti_id' for the search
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
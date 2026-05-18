<?php

namespace App\Http\Controllers;

use App\Models\IssueReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IssueReportController extends Controller
{
    // --- FOR USER ---

    // Save a new report from the user
    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'description' => 'required|string',
            'attachment' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
        ]);

        $path = null;
        if ($request->hasFile('attachment')) {
            // Save the uploaded image in the storage/app/public/reports folder
            $path = $request->file('attachment')->store('reports', 'public');
        }

        // Find the locker that the user is currently renting
        $activeRental = \App\Models\Rental::where('user_id', auth()->id())
                                          ->whereIn('status', ['Active', 'Overdue'])
                                          ->first();
                                          
        $lockerId = $activeRental ? $activeRental->locker_id : null;

        // Create the issue report record in the database
        IssueReport::create([
            'user_id' => auth()->id(),
            'locker_id' => $lockerId,
            'category' => $request->category,
            'description' => $request->description,
            'attachment_path' => $path,
            'status' => 'pending', // Automatically set status to pending
        ]);

        // --- NEW ADDITION: Send notification to Admin ---
        // Assuming user_id 1 is the main Admin account
        \App\Models\Notification::create([
            'user_id' => 1, 
            'title' => 'New Issue Report',
            'message' => 'A new issue report has been submitted by user: ' . auth()->user()->name,
            'type' => 'Report',
            'is_read' => 0 // 0 means unread status
        ]);
        // ------------------------------------------------

        return redirect()->back()->with('success', 'Your report has been successfully submitted!');
    }

    // --- FOR ADMIN ---

    // Display admin dashboard (filtered by status)
    public function adminIndex(Request $request)
    {
        $status = $request->input('status', 'pending');

        $reports = IssueReport::where('status', $status)
            ->with('user')
            ->latest()
            ->get();

        // Calculate the totals to be displayed on the tabs (Pending, In Progress, Resolved)
        $counts = [
            'pending' => IssueReport::where('status', 'pending')->count(),
            'in_progress' => IssueReport::where('status', 'in_progress')->count(),
            'resolved' => IssueReport::where('status', 'resolved')->count(),
        ];

        return view('admin.reports.index', compact('reports', 'counts', 'status'));
    }

    
    // ==========================================
    // Display specific report details
    public function show($id)
    {
        // Fetch report data along with user information
        $report = IssueReport::with('user')->findOrFail($id);
        
        return view('admin.reports.show', compact('report'));
    }

    // Admin updates status or replies to the report
    public function updateStatus(Request $request, $id)
    {
        $report = IssueReport::findOrFail($id);

        $report->update([
            'status' => $request->status, // 'in_progress' or 'resolved'
            'admin_reply' => $request->admin_reply
        ]);

        // --- UPDATED NOTIFICATION CODE ---
        // Fire a notification to the user if admin resolves the issue or sends a reply
        if ($request->status == 'resolved' || !empty($request->admin_reply)) {
            
            // 1. Create the base message (showing category and status)
            $notificationMessage = 'Your issue report for category "' . $report->category . '" has been updated. Status: ' . ucfirst($request->status) . '.';
            
            // 2. If the admin entered a reply text, append it to the base message
            if (!empty($request->admin_reply)) {
                $notificationMessage .= ' Admin message: "' . $request->admin_reply . '"';
            }

            \App\Models\Notification::create([
                'user_id' => $report->user_id, // Target the specific user who made the report
                'title' => 'Admin Reply',
                'message' => $notificationMessage, // Insert the combined message
                'type' => 'Reply',
                'is_read' => 0
            ]);
        }
        // ------------------------------------

        // If the status is changed to resolved, redirect back to the resolved report list
        if ($request->status == 'resolved') {
            return redirect()->route('admin.reports.index', ['status' => 'resolved'])->with('success', 'Issue has been resolved and user notified.');
        }

        return redirect()->back()->with('success', 'Report status has been successfully updated.');
    }
}
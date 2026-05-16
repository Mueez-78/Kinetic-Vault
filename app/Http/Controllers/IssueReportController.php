<?php

namespace App\Http\Controllers;

use App\Models\IssueReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class IssueReportController extends Controller
{
    // --- UNTUK USER ---

    // Simpan report baru dari user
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

    // --- UNTUK ADMIN ---

    // Paparkan dashboard admin (ikut status)
    public function adminIndex(Request $request)
    {
        $status = $request->input('status', 'pending');

        $reports = IssueReport::where('status', $status)
            ->with('user')
            ->latest()
            ->get();

        // Kira jumlah untuk dipaparkan pada tab (Pending, In Progress, Resolved)
        $counts = [
            'pending' => IssueReport::where('status', 'pending')->count(),
            'in_progress' => IssueReport::where('status', 'in_progress')->count(),
            'resolved' => IssueReport::where('status', 'resolved')->count(),
        ];

        return view('admin.reports.index', compact('reports', 'counts', 'status'));
    }

    
    // TAMBAH FUNGSI SHOW DI SINI
    // ==========================================
    // Paparkan details / butiran report secara spesifik
    public function show($id)
    {
        // Ambil data report beserta maklumat user
        $report = IssueReport::with('user')->findOrFail($id);
        
        return view('admin.reports.show', compact('report'));
    }

    // Admin kemaskini status atau balas report
    public function updateStatus(Request $request, $id)
    {
        $report = IssueReport::findOrFail($id);

        $report->update([
            'status' => $request->status, // 'in_progress' atau 'resolved'
            'admin_reply' => $request->admin_reply
        ]);

        // Kalau status ditukar kepada resolved, mungkin kita nak redirect balik ke senarai report
        if ($request->status == 'resolved') {
            return redirect()->route('admin.reports.index', ['status' => 'resolved'])->with('success', 'Aduan telah diselesaikan.');
        }

        return redirect()->back()->with('success', 'Status aduan telah dikemaskini.');
    }
}
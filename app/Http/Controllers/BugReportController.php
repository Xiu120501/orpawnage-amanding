<?php

namespace App\Http\Controllers;

use App\Models\BugReport;
use App\Traits\Auditable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BugReportController extends Controller
{
    use Auditable;

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:1000',
            'screenshot' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'email' => 'nullable|email|max:255',
        ]);

        $bugReport = new BugReport();
        $bugReport->description = $request->description;
        $bugReport->page_url = $request->page_url;
        $bugReport->user_agent = $request->user_agent;
        $bugReport->status = 'pending';

        if (Auth::check()) {
            $bugReport->user_id = Auth::id();
        } else {
            // If user is not authenticated, store their email if provided
            $bugReport->email = $request->email;
        }

        // Handle screenshot upload
        if ($request->hasFile('screenshot')) {
            $screenshot = $request->file('screenshot');
            $filename = 'bug_report_' . time() . '_' . uniqid() . '.' . $screenshot->getClientOriginalExtension();
            $path = $screenshot->storeAs('bug_reports', $filename, 'public');
            $bugReport->screenshot_path = $path;
        }

        $bugReport->save();

        return response()->json([
            'success' => true,
            'message' => 'Bug report submitted successfully!'
        ]);
    }

    // Admin
    public function index(Request $request)
    {
        // Include trashed reports AND trashed users
        $query = BugReport::where('status', '!=', 'archived') // Exclude archived
            ->orderBy('created_at', 'desc');

        // Status filter - only apply if a specific status is selected
        if ($request->has('status') && $request->status !== '' && $request->status !== null) {
            $query->where('status', $request->status);
        }

        // Search filter
        if ($request->has('search') && $request->search !== '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('description', 'like', "%{$searchTerm}%")
                    ->orWhere('id', 'like', "%{$searchTerm}%")
                    ->orWhere('admin_notes', 'like', "%{$searchTerm}%")
                    ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                        $userQuery->withTrashed()
                            ->where('username', 'like', "%{$searchTerm}%");
                    })
                    ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        $bugReports = $query->paginate(15);

        return view('admin.bug-reports', compact('bugReports'));
    }

    public function archive(Request $request)
    {
        $request->validate([
            'bug_report_id' => 'required|exists:bug_reports,id'
        ]);

        $bugReport = BugReport::findOrFail($request->bug_report_id);

        if ($bugReport->status === 'archived') {
            return redirect()->back()->with('error', 'Bug report is already archived.');
        }

        $oldStatus = $bugReport->status;
        $bugReport->update([
            'previous_status' => $bugReport->status,
            'status' => 'archived'
        ]);

        // Record audit trail
        $this->recordAuditTrail(
            'archive_bug_report',
            "Archived bug report #{$bugReport->id}",
            [
                'bug_report_id' => $bugReport->id,
                'old_status' => $oldStatus,
                'new_status' => 'archived'
            ],
            $request
        );

        return redirect()->back()->with('success', 'Bug report archived successfully.');
    }

    public function destroy(BugReport $bugReport)
    {
        // Only allow deletion if already archived
        if ($bugReport->status !== 'archived') {
            return redirect()->back()->with('error', 'Bug report must be archived before deletion.');
        }

        if ($bugReport->screenshot_path) {
            Storage::disk('public')->delete($bugReport->screenshot_path);
        }

        // Record audit trail before deletion
        $this->recordAuditTrail(
            'delete_bug_report',
            "Deleted bug report #{$bugReport->id}",
            [
                'bug_report_id' => $bugReport->id,
                'description_preview' => substr($bugReport->description, 0, 100) . (strlen($bugReport->description) > 100 ? '...' : '')
            ]
        );

        $bugReport->delete();

        return redirect()->back()->with('success', 'Bug report deleted successfully!');
    }

    public function updateStatus(Request $request, BugReport $bugReport)
    {
        Log::info('BugReport updateStatus called', [
            'bug_report_id' => $bugReport->id,
            'request_data' => $request->all(),
            'current_status' => $bugReport->status,
            'current_notes' => $bugReport->admin_notes
        ]);

        $request->validate([
            'status' => 'required|in:pending,in_progress,resolved',
        ]);

        $oldStatus = $bugReport->status;
        $bugReport->status = $request->status;

        if ($request->status === 'resolved') {
            $bugReport->resolved_at = now();
        }

        $bugReport->save();

        // Record audit trail
        $this->recordAuditTrail(
            'update_bug_report_status',
            "Updated bug report #{$bugReport->id} status from {$oldStatus} to {$request->status}",
            [
                'bug_report_id' => $bugReport->id,
                'old_status' => $oldStatus,
                'new_status' => $request->status,
            ],
            $request
        );

        return response()->json([
            'success' => true,
            'message' => 'Bug report status updated successfully!'
        ]);
    }

    public function addNote(Request $request)
    {
        $request->validate([
            'bug_report_id' => 'required|exists:bug_reports,id',
            'note' => 'required|string|max:1000',
        ]);

        $bugReport = BugReport::findOrFail($request->bug_report_id);

        // Check if bug report is not resolved
        if ($bugReport->status === 'resolved') {
            return redirect()->back()->with('error', 'Cannot add notes to resolved bug reports.');
        }

        // Get existing notes or initialize empty array
        $adminNotes = $bugReport->admin_notes ? json_decode($bugReport->admin_notes, true) : [];

        // Add new note
        $adminNotes[] = [
            'admin_name' => Auth::user()->email ?? 'Admin',
            'note' => $request->note,
            'created_at' => now()->toDateTimeString(),
        ];

        // Update bug report
        $bugReport->admin_notes = json_encode($adminNotes);
        $bugReport->save();

        // Record audit trail
        $this->recordAuditTrail(
            'add_bug_report_note',
            "Added note to bug report #{$bugReport->id}",
            [
                'bug_report_id' => $bugReport->id,
                'note_preview' => substr($request->note, 0, 100) . (strlen($request->note) > 100 ? '...' : '')
            ],
            $request
        );

        return redirect()->back()->with('success', 'Admin note added successfully.');
    }
}

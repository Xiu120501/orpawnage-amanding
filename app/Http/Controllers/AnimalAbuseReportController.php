<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AnimalAbuseReport;
use App\Notifications\AnimalAbuseStatusNotification;
use App\Traits\Auditable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AnimalAbuseReportController extends Controller
{
    use Auditable;

    const MAX_IMAGE_SIZE = 1024;
    const IMAGE_QUALITY = 85;
    const MAX_IMAGE_WIDTH = 1200;
    const MAX_IMAGE_HEIGHT = 1200;

    // Admin
    public function index(Request $request)
    {
        // Include trashed reports AND trashed users
        $query = AnimalAbuseReport::withTrashed()
            ->with(['user' => function ($query) {
                $query->withTrashed();
            }]);

        // Exclude archived reports by default
        if ($request->status !== 'archived') {
            $query->where('status', '!=', 'archived');
        }

        // Status Filter
        $status = $request->status;
        $search = $request->search;

        if ($status && in_array($status, ['pending', 'action taken', 'rejected'])) {
            $query->where('status', $status);
        } else if (!$status) {
            $query->where('status', 'pending');
            $status = 'pending';
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('report_number', 'like', "%$search%")
                    ->orWhere('full_name', 'like', "%$search%")
                    ->orWhere('contact_no', 'like', "%$search%");
            });
        }

        // Sorting
        $direction = $request->get('direction', 'desc');
        $query->orderBy('created_at', $direction === 'asc' ? 'asc' : 'desc');

        $reports = $query->paginate(12)
            ->appends($request->query());

        return view('admin.abused-stray-reports', compact('reports'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => ['nullable', 'string', 'max:255'],
            'contact_no' => ['required', 'string', 'regex:/^09\d{9}$/', 'size:11'],
            'incident_location' => ['required', 'string'],
            'incident_date' => ['required', 'date', 'before_or_equal:today'],
            'species' => ['required', 'string'],
            'animal_condition' => ['required', 'string'],
            'additional_notes' => ['required', 'string'],
            'valid_id' => ['required', 'file', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:' . self::MAX_IMAGE_SIZE],
            'incident_photos' => ['required', 'array', 'max:5'],
            'incident_photos.*' => ['file', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:' . self::MAX_IMAGE_SIZE],
        ]);

        // Add custom validation for total upload size (25MB limit for abuse reports)
        $validator->after(function ($validator) use ($request) {
            $totalSize = 0;

            if ($request->hasFile('valid_id')) {
                $totalSize += $request->file('valid_id')->getSize();
            }

            if ($request->hasFile('incident_photos')) {
                foreach ($request->file('incident_photos') as $photo) {
                    $totalSize += $photo->getSize();
                }
            }

            // 25MB total limit (25 * 1024 * 1024 bytes)
            if ($totalSize > 26214400) {
                $validator->errors()->add('files', 'Total file size cannot exceed 25MB.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
        $validated['user_id'] = Auth::id();
        $validated['report_number'] = $this->generateUniqueReportNumber();

        // Clean up text fields
        $validated['full_name'] = $validated['full_name'] ? ucwords(strtolower(trim($validated['full_name']))) : null;
        $validated['incident_location'] = ucfirst(trim($validated['incident_location']));
        $validated['species'] = ucwords(strtolower(trim($validated['species'])));
        $validated['additional_notes'] = trim($validated['additional_notes']);

        // Optimize and store Valid ID
        if ($request->hasFile('valid_id')) {
            $validIdPath = $this->optimizeAndStoreImage($request->file('valid_id'), $validated['report_number'], 'valid_id');
            $validated['valid_id_path'] = $validIdPath;
            unset($validated['valid_id']);
        }

        // Optimize and store Incident Photos
        $incidentPhotos = [];
        if ($request->hasFile('incident_photos')) {
            foreach ($request->file('incident_photos') as $index => $photo) {
                $incidentPhotoPath = $this->optimizeAndStoreImage($photo, $validated['report_number'], "incident_photo_{$index}");
                $incidentPhotos[] = $incidentPhotoPath;
            }
            unset($validated['incident_photos']);
        }

        $validated['incident_photos'] = json_encode($incidentPhotos);
        $validated['status'] = 'pending';

        $report = AnimalAbuseReport::create($validated);
        $report->user->notify(new AnimalAbuseStatusNotification($report->id));

        return redirect()->back()->with('success', 'Report submitted successfully! Kindly await for an email update or visit the ' . '<a href="/transactions/abused-status" class="text-blue-500">Transactions' . "</a>" . ' page to track your application.');
    }

    public function addNote(Request $request)
    {
        $request->validate([
            'report_id' => ['required', 'exists:animal_abuse_reports,id'],
            'note' => ['required', 'string', 'max:1000']
        ]);

        // Include trashed reports when finding
        $report = AnimalAbuseReport::withTrashed()->findOrFail($request->report_id);

        // Allow notes on archived reports
        if (!in_array($report->status, ['pending', 'action taken', 'rejected', 'archived'])) {
            return redirect()->back()->with('error', 'Cannot add notes to reports in this status.');
        }

        // Get existing notes or create empty array
        $adminNotes = $report->admin_notes ? json_decode($report->admin_notes, true) : [];

        // Add new note
        $adminNotes[] = [
            'note' => $request->note,
            'admin_name' => Auth::user()->email ?? 'Admin',
            'created_at' => now()->toDateTimeString()
        ];

        $report->update(['admin_notes' => json_encode($adminNotes)]);

        // Record audit trail
        $this->recordAuditTrail(
            'add_abuse_report_note',
            "Added note to animal abuse report #{$report->report_number}",
            [
                'report_id' => $report->id,
                'report_number' => $report->report_number,
                'note_preview' => substr($request->note, 0, 100) . (strlen($request->note) > 100 ? '...' : '')
            ],
            $request
        );

        return redirect()->back()
            ->with('success', 'Admin note added successfully to report #' . $report->report_number);
    }

    public function acknowledge(Request $request)
    {
        $request->validate([
            'report_id' => ['required', 'exists:animal_abuse_reports,id']
        ]);

        // Include trashed reports when finding
        $report = AnimalAbuseReport::withTrashed()->findOrFail($request->report_id);

        // Only allow acknowledging pending reports
        if ($report->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending reports can be acknowledged.');
        }

        $oldStatus = $report->status;
        $report->update(['status' => 'action taken']);

        try {
            $report->user->notify(new AnimalAbuseStatusNotification($report->id));

            // Record audit trail
            $this->recordAuditTrail(
                'acknowledge_abuse_report',
                "Acknowledged animal abuse report #{$report->report_number} as action taken",
                [
                    'report_id' => $report->id,
                    'report_number' => $report->report_number,
                    'species' => $report->species,
                    'old_status' => $oldStatus,
                    'new_status' => 'action taken'
                ],
                $request
            );

            return redirect()->back()
                ->with('success', 'Report #' . $report->report_number . ' has been marked as action taken and user notified.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Report acknowledged but failed to send notification.');
        }
    }

    public function reject(Request $request)
    {
        $request->validate([
            'report_id' => ['required', 'exists:animal_abuse_reports,id'],
            'reject_reason' => ['required', 'string']
        ]);

        // Include trashed reports when finding
        $report = AnimalAbuseReport::withTrashed()->findOrFail($request->report_id);

        // Only allow rejecting pending reports
        if ($report->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending reports can be rejected.');
        }

        $oldStatus = $report->status;
        $report->update([
            'status' => 'rejected',
            'reject_reason' => $request->reject_reason
        ]);

        try {
            $report->user->notify(new AnimalAbuseStatusNotification($report->id));

            // Record audit trail
            $this->recordAuditTrail(
                'reject_abuse_report',
                "Rejected animal abuse report #{$report->report_number}",
                [
                    'report_id' => $report->id,
                    'report_number' => $report->report_number,
                    'species' => $report->species,
                    'old_status' => $oldStatus,
                    'new_status' => 'rejected',
                    'reject_reason' => $request->reject_reason
                ],
                $request
            );

            return redirect()->back()
                ->with('success', 'Report has been rejected and user notified.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Report rejected but failed to send notification.');
        }
    }

    public function destroy(AnimalAbuseReport $abusedReport)
    {
        // Delete the associated valid ID if it exists
        if ($abusedReport->valid_id_path) {
            Storage::disk('public')->delete($abusedReport->valid_id_path);
        }

        // Delete all incident photos
        if ($abusedReport->incident_photos) {
            foreach (json_decode($abusedReport->incident_photos) as $photo) {
                Storage::disk('public')->delete($photo);
            }
        }

        $abusedReport->delete();

        return redirect()->back()
            ->with('success', 'Report has been deleted successfully.');
    }

    private function generateUniqueReportNumber()
    {
        do {
            $date = now()->format('Ymd');
            $random = strtoupper(Str::random(3)) . rand(100, 999);
            $reportNumber = "RAS{$date}{$random}";
        } while (AnimalAbuseReport::where('report_number', $reportNumber)->exists());

        return $reportNumber;
    }

    public function archive(Request $request)
    {
        $request->validate([
            'report_id' => 'required|exists:animal_abuse_reports,id'
        ]);

        // Include trashed reports when finding
        $report = AnimalAbuseReport::withTrashed()->findOrFail($request->report_id);

        if ($report->status !== 'action taken' && $report->status !== 'rejected') {
            return redirect()->back()->with('error', 'Only reports with action taken or rejected status can be archived.');
        }

        $oldStatus = $report->status;
        $report->update([
            'previous_status' => $report->status,
            'status' => 'archived'
        ]);

        // Record audit trail
        $this->recordAuditTrail(
            'archive_abuse_report',
            "Archived animal abuse report #{$report->report_number}",
            [
                'report_id' => $report->id,
                'report_number' => $report->report_number,
                'old_status' => $oldStatus,
                'new_status' => 'archived'
            ],
            $request
        );

        return redirect()->back()->with('success', 'Report has been archived.');
    }

    public function unarchive(Request $request)
    {
        $request->validate([
            'report_id' => 'required|exists:animal_abuse_reports,id'
        ]);

        // Include trashed reports when finding
        $report = AnimalAbuseReport::withTrashed()->findOrFail($request->report_id);

        if ($report->status !== 'archived') {
            return redirect()->back()->with('error', 'Only archived reports can be unarchived.');
        }

        if (!$report->previous_status) {
            return redirect()->back()->with('error', 'Cannot unarchive report: previous status not found.');
        }

        $oldStatus = $report->status;
        $report->update([
            'status' => $report->previous_status,
            'previous_status' => null
        ]);

        // Record audit trail
        $this->recordAuditTrail(
            'unarchive_abuse_report',
            "Unarchived animal abuse report #{$report->report_number}",
            [
                'report_id' => $report->id,
                'report_number' => $report->report_number,
                'old_status' => $oldStatus,
                'new_status' => $report->status
            ],
            $request
        );

        return redirect()->back()->with('success', 'Report has been unarchived successfully.');
    }

    /**
     * Optimize and store uploaded image with reduced file size using Intervention Image
     */
    private function optimizeAndStoreImage($imageFile, $reportNumber, $type)
    {
        // Create image instance using ImageManager with Driver
        $manager = new ImageManager(new Driver());
        $image = $manager->read($imageFile);

        $filename = "{$type}_{$reportNumber}.webp";

        // Optimize image dimensions
        $this->optimizeImageDimensions($image);

        // Encode as WebP with quality setting for best compression
        $optimizedImage = $image->toWebp(self::IMAGE_QUALITY);

        // Store the optimized image in appropriate directory
        $directory = $type === 'valid_id' ? 'abuse_report_valid_ids' : 'incident_photos';
        $path = $directory . '/' . $filename;

        Storage::disk('public')->put($path, $optimizedImage);

        return $path;
    }

    /**
     * Optimize image dimensions for file size reduction
     */
    private function optimizeImageDimensions($image)
    {
        $currentWidth = $image->width();
        $currentHeight = $image->height();

        // Only resize if image is larger than our maximum dimensions
        if ($currentWidth > self::MAX_IMAGE_WIDTH || $currentHeight > self::MAX_IMAGE_HEIGHT) {
            $image->scale(
                width: self::MAX_IMAGE_WIDTH,
                height: self::MAX_IMAGE_HEIGHT
            );
        }
    }
}

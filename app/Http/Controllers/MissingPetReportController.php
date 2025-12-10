<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MissingPetReport;
use App\Models\User;
use App\Notifications\MissingPetAlert;
use App\Notifications\MissingPetStatusNotification;
use App\Traits\Auditable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class MissingPetReportController extends Controller
{
    use Auditable;

    const MAX_IMAGE_SIZE = 10240;
    const IMAGE_QUALITY = 85;
    const MAX_IMAGE_WIDTH = 1200;
    const MAX_IMAGE_HEIGHT = 1200;

    // Public view for missing pets page
    public function publicIndex()
    {
        $recentPosts = MissingPetReport::where(function ($query) {
            $query->where('status', 'approved')
                ->orWhere('previous_status', 'approved');
        })
            ->latest('last_reposted_at')
            ->latest('created_at')
            ->take(8)
            ->get();

        return view('missing-form', compact('recentPosts'));
    }

    public function browsePage()
    {
        $recentPosts = MissingPetReport::where(function ($query) {
            $query->where('status', 'approved')
                ->orWhere('previous_status', 'approved');
        })
            ->latest('last_reposted_at')
            ->latest('created_at')
            ->paginate(12);

        return view('missing-pets-browse', compact('recentPosts'));
    }

    public function show($slug)
    {
        $post = MissingPetReport::where('slug', $slug)
            ->where(function ($query) {
                $query->where('status', 'approved')
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('status', 'archived')
                            ->where('previous_status', 'approved');
                    });
            })
            ->firstOrFail();

        return view('missing-pet-detail', compact('post'));
    }

    // User transaction page - view own reports
    public function userIndex(Request $request)
    {
        $query = MissingPetReport::where('user_id', Auth::id());

        // Status Filter
        $status = $request->status;
        $search = $request->search;

        if ($status && in_array($status, ['pending', 'approved', 'rejected', 'found'])) {
            // Check both current status and previous_status for archived reports
            $query->where(function ($q) use ($status) {
                $q->where('status', $status)
                    ->orWhere(function ($subQ) use ($status) {
                        $subQ->where('status', 'archived')
                            ->where('previous_status', $status);
                    });
            });
        } elseif ($status === 'archived') {
            // Allow filtering for archived status
            $query->where('status', 'archived');
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('report_number', 'like', "%$search%")
                    ->orWhere('pet_name', 'like', "%$search%");
            });
        }

        // Order by last reposted date first, then created date
        $query->latest('last_reposted_at')
            ->latest('created_at');

        $missingReports = $query->paginate(12)->appends($request->query());

        return view('transactions.missing', compact('missingReports'));
    }

    // Admin
    public function index(Request $request)
    {
        // FIXED: Do NOT use withTrashed() on the main model
        // Only include withTrashed() on the user relationship
        $query = MissingPetReport::query()
            ->with(['user' => function ($query) {
                $query->withTrashed(); // Include soft deleted users
            }]);

        // Exclude archived reports from admin view
        $query->where('status', '!=', 'archived');

        $status = $request->status;
        $search = $request->search;

        if ($status && in_array($status, ['pending', 'approved', 'rejected', 'found'])) {
            $query->where('status', $status);
        } else if (!$status) {
            $query->where('status', 'pending');
            $status = 'pending'; // Set the status variable for the view
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('report_number', 'like', "%$search%")
                    ->orWhere('owner_name', 'like', "%$search%")
                    ->orWhere('pet_name', 'like', "%$search%")
                    ->orWhere('contact_no', 'like', "%$search%");
            });
        }

        $direction = $request->get('direction', 'desc');
        $query->orderBy('created_at', $direction === 'asc' ? 'asc' : 'desc');

        $reports = $query->paginate(12)->appends($request->query());

        // Add duplicate detection for each report
        $reports->each(function ($report) {
            if ($report->user_id) {
                // Find other reports by same user (excluding current report and archived)
                // Only show pending and approved reports (not rejected/found/archived)
                $report->duplicateReports = MissingPetReport::where('user_id', $report->user_id)
                    ->where('id', '!=', $report->id)
                    ->whereIn('status', ['pending', 'approved'])
                    ->orderBy('created_at', 'desc')
                    ->get(['id', 'report_number', 'pet_name', 'status', 'created_at']);
            } else {
                $report->duplicateReports = collect(); // Empty collection if no user_id
            }
        });

        return view('admin.missing-pet-reports', compact('reports'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'owner_name' => ['required', 'string', 'max:255'],
            'contact_no' => ['required', 'string', 'regex:/^09\d{9}$/', 'size:11'],
            'pet_name' => ['required', 'string', 'max:255'],
            'pet_species' => ['required', 'in:cat,dog,other'],
            'pet_age' => ['required', 'string', 'max:50'],
            'pet_sex' => ['required', 'in:male,female,unknown'],
            'pet_breed' => ['required', 'string', 'max:100'],
            'pet_color' => ['required', 'string', 'max:100'],
            'last_seen_location' => ['required', 'string'],
            'last_seen_date' => ['required', 'date', 'before_or_equal:today'],
            'pet_description' => ['required', 'string'],
            'valid_id' => ['required', 'file', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:' . self::MAX_IMAGE_SIZE],
            'pet_photos' => ['required', 'array', 'max:5'],
            'pet_photos.*' => ['file', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:' . self::MAX_IMAGE_SIZE],
            'location_photos' => ['nullable', 'array', 'max:5'],
            'location_photos.*' => ['file', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:' . self::MAX_IMAGE_SIZE],
        ]);

        $validator->after(function ($validator) use ($request) {
            $totalSize = 0;

            if ($request->hasFile('valid_id')) {
                $totalSize += $request->file('valid_id')->getSize();
            }
            if ($request->hasFile('pet_photos')) {
                foreach ($request->file('pet_photos') as $photo) {
                    $totalSize += $photo->getSize();
                }
            }
            if ($request->hasFile('location_photos')) {
                foreach ($request->file('location_photos') as $photo) {
                    $totalSize += $photo->getSize();
                }
            }

            if ($totalSize > 26214400) {
                $validator->errors()->add('files', 'Total file size cannot exceed 25MB.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('submission_error', 'Failed to submit report. Please check the form for errors.');
        }

        $validated = $validator->validated();

        $validated['report_number'] = $this->generateUniqueReportNumber();
        $validated['slug'] = $this->generateSlug($validated['pet_name'], $validated['report_number']);
        $validated['user_id'] = Auth::id();

        // Clean up text fields
        $validated['owner_name'] = ucwords(strtolower(trim($validated['owner_name'])));
        $validated['pet_name'] = ucwords(strtolower(trim($validated['pet_name'])));
        $validated['pet_age'] = trim($validated['pet_age']);
        $validated['pet_breed'] = ucwords(strtolower(trim($validated['pet_breed'])));
        $validated['pet_color'] = ucwords(strtolower(trim($validated['pet_color'])));
        $validated['last_seen_location'] = ucfirst(trim($validated['last_seen_location']));
        $validated['pet_description'] = trim($validated['pet_description']);

        // Optimize and store valid ID
        if ($request->hasFile('valid_id')) {
            $validIdPath = $this->optimizeAndStoreImage($request->file('valid_id'), $validated['report_number'], 'valid_id');
            $validated['valid_id_path'] = $validIdPath;
            unset($validated['valid_id']);
        }

        // Optimize and store pet photos
        $petPhotos = [];
        if ($request->hasFile('pet_photos')) {
            foreach ($request->file('pet_photos') as $index => $photo) {
                $petPhotoPath = $this->optimizeAndStoreImage($photo, $validated['report_number'], "pet_photo_{$index}");
                $petPhotos[] = $petPhotoPath;
            }
            unset($validated['pet_photos']);
        }
        $validated['pet_photos'] = json_encode($petPhotos);

        // Optimize and store location photos
        $locationPhotos = [];
        if ($request->hasFile('location_photos')) {
            foreach ($request->file('location_photos') as $index => $photo) {
                $locationPhotoPath = $this->optimizeAndStoreImage($photo, $validated['report_number'], "location_photo_{$index}");
                $locationPhotos[] = $locationPhotoPath;
            }
            unset($validated['location_photos']);
        }
        $validated['location_photos'] = json_encode($locationPhotos);
        $validated['status'] = 'pending';

        $report = MissingPetReport::create($validated);

        $report->user->notify(new MissingPetStatusNotification($report->id));

        return redirect()->back()->with('success', 'Missing pet report submitted successfully! Kindly await for an email update or visit the <a href="/transactions/missing-status" class="text-blue-500 underline">Transactions</a> page to track your report.');
    }

    public function approve(Request $request)
    {
        $request->validate([
            'report_id' => ['required', 'exists:missing_pet_reports,id']
        ]);

        // Don't need withTrashed here - only approve non-deleted reports
        $report = MissingPetReport::findOrFail($request->report_id);

        if ($report->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending reports can be approved.');
        }

        $oldStatus = $report->status;
        $report->update([
            'status' => 'approved',
            'previous_status' => null,
            'last_reposted_at' => now()
        ]);

        try {
            $report->user->notify(new MissingPetStatusNotification($report->id));

            // Get user count for bulk notification
            $userCount = User::count();

            User::chunkById(500, function ($users) use ($report) {
                Notification::send($users, new MissingPetAlert($report));
            });

            // Record audit trail with bulk notification details
            $this->recordAuditTrail(
                'approve_missing_pet',
                "Approved missing pet report #{$report->report_number} for {$report->pet_name} and sent alerts to {$userCount} users",
                [
                    'report_id' => $report->id,
                    'report_number' => $report->report_number,
                    'pet_name' => $report->pet_name,
                    'owner_name' => $report->owner_name,
                    'old_status' => $oldStatus,
                    'new_status' => 'approved',
                    'bulk_notification_count' => $userCount,
                    'notification_type' => 'missing_pet_alert'
                ],
                $request
            );

            return redirect()->back()
                ->with('success', 'Report #' . $report->report_number . ' has been approved and posted. Missing pet alerts have been sent to all users.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Report approved but failed to send notifications: ' . $e->getMessage());
        }
    }

    public function reject(Request $request)
    {
        $request->validate([
            'report_id' => ['required', 'exists:missing_pet_reports,id'],
            'reject_reason' => ['required', 'string']
        ]);

        // Don't need withTrashed here - only reject non-deleted reports
        $report = MissingPetReport::findOrFail($request->report_id);

        if ($report->status !== 'pending') {
            return redirect()->back()->with('error', 'Only pending reports can be rejected.');
        }

        $oldStatus = $report->status;
        $report->update([
            'status' => 'rejected',
            'previous_status' => null,
            'reject_reason' => $request->reject_reason
        ]);

        try {
            $report->user->notify(new MissingPetStatusNotification($report->id));

            // Record audit trail
            $this->recordAuditTrail(
                'reject_missing_pet',
                "Rejected missing pet report #{$report->report_number} for {$report->pet_name}",
                [
                    'report_id' => $report->id,
                    'report_number' => $report->report_number,
                    'pet_name' => $report->pet_name,
                    'owner_name' => $report->owner_name,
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

    public function markAsFound(Request $request)
    {
        $request->validate([
            'report_id' => ['required', 'exists:missing_pet_reports,id']
        ]);

        $report = MissingPetReport::findOrFail($request->report_id);

        if ($report->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $report->update([
            'status' => 'found',
            'previous_status' => null // Clear previous_status when marking as found
        ]);

        $report->user->notify(new MissingPetStatusNotification($report->id));

        return redirect()->back()
            ->with('success', 'Your missing pet has been marked as found! Congratulations!');
    }

    public function repost(Request $request)
    {
        $request->validate([
            'report_id' => ['required', 'exists:missing_pet_reports,id']
        ]);

        $report = MissingPetReport::findOrFail($request->report_id);

        if ($report->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        // Check both status and previous_status for archived reports
        $isApproved = $report->status === 'approved' ||
            ($report->status === 'archived' && $report->previous_status === 'approved');

        if (!$isApproved) {
            return redirect()->back()->with('error', 'Only approved reports can be reposted.');
        }

        $lastReposted = $report->last_reposted_at ?? $report->created_at;

        // Calculate the date when reposting becomes available
        $availableAt = \Carbon\Carbon::parse($lastReposted)->addDays(5);
        $canRepost = now()->gte($availableAt); // Check if now is greater than or equal to available date

        if (!$canRepost) {
            return redirect()->back()
                ->with('error', "You can repost this report on {$availableAt->format('M j, Y \\a\\t g:i A')}");
        }

        $report->update(['last_reposted_at' => now()]);

        return redirect()->back()
            ->with('success', 'Your missing pet report has been reposted to the top!');
    }

    public function destroy($id)
    {
        $missingReport = MissingPetReport::findOrFail($id);

        // Check if user owns this report
        if ($missingReport->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        // Delete valid ID image
        if ($missingReport->valid_id_path) {
            Storage::disk('public')->delete($missingReport->valid_id_path);
        }

        // Delete pet photos
        if ($missingReport->pet_photos) {
            foreach (json_decode($missingReport->pet_photos) as $photo) {
                Storage::disk('public')->delete($photo);
            }
        }

        // Delete location photos
        if ($missingReport->location_photos) {
            foreach (json_decode($missingReport->location_photos) as $photo) {
                Storage::disk('public')->delete($photo);
            }
        }

        $missingReport->delete();

        return redirect()->back()
            ->with('success', 'Missing pet report has been deleted successfully.');
    }

    public function archive(Request $request)
    {
        $request->validate([
            'report_id' => 'required|exists:missing_pet_reports,id'
        ]);

        // Don't need withTrashed here - only archive non-deleted reports
        $report = MissingPetReport::findOrFail($request->report_id);

        if (!in_array($report->status, ['approved', 'rejected', 'found'])) {
            return redirect()->back()->with('error', 'Only approved, rejected, or found reports can be archived.');
        }

        $oldStatus = $report->status;
        $report->update([
            'previous_status' => $report->status,
            'status' => 'archived'
        ]);

        // Record audit trail
        $this->recordAuditTrail(
            'archive_missing_pet',
            "Archived missing pet report #{$report->report_number}",
            [
                'report_id' => $report->id,
                'report_number' => $report->report_number,
                'pet_name' => $report->pet_name,
                'old_status' => $oldStatus,
                'new_status' => 'archived'
            ],
            $request
        );

        return redirect()->back()->with('success', 'Missing pet report archived successfully.');
    }

    public function unarchive(Request $request)
    {
        $request->validate([
            'report_id' => 'required|exists:missing_pet_reports,id'
        ]);

        // Don't need withTrashed here - only unarchive non-deleted reports
        $report = MissingPetReport::findOrFail($request->report_id);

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
            'unarchive_missing_pet',
            "Unarchived missing pet report #{$report->report_number}",
            [
                'report_id' => $report->id,
                'report_number' => $report->report_number,
                'pet_name' => $report->pet_name,
                'old_status' => $oldStatus,
                'new_status' => $report->status
            ],
            $request
        );

        return redirect()->back()->with('success', 'Missing pet report unarchived successfully.');
    }

    private function generateUniqueReportNumber()
    {
        do {
            $date = now()->format('Ymd');
            $random = strtoupper(Str::random(3)) . rand(100, 999);
            $reportNumber = "MPR{$date}{$random}";
        } while (MissingPetReport::where('report_number', $reportNumber)->exists());

        return $reportNumber;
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
        $directory = 'missing_pet_' . ($type === 'valid_id' ? 'valid_ids' : 'photos');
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

    private function generateSlug($petName, $reportNumber)
    {
        $slug = Str::slug($petName . ' ' . $reportNumber);

        // Ensure slug is unique
        $originalSlug = $slug;
        $counter = 1;
        while (MissingPetReport::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}

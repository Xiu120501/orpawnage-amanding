<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AdoptionApplication;
use App\Models\Pet;
use App\Notifications\AdoptionStatusNotification;
use App\Notifications\PetAdoptionAnnouncement;
use App\Notifications\PetAvailableAgainNotification;
use App\Traits\Auditable;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Notification;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AdoptionApplicationController extends Controller
{
    use Auditable;

    const APPLICATION_LIMIT = 20;
    const MAX_IMAGE_SIZE = 10240;
    const IMAGE_QUALITY = 85;
    const MAX_IMAGE_WIDTH = 1200;
    const MAX_IMAGE_HEIGHT = 1200;

    // Admin
    public function index()
    {
        $status = request('status');
        $search = request('search');
        $direction = request('direction', 'desc');

        // Include trashed applications AND trashed users
        $query = AdoptionApplication::withTrashed()
            ->with([
                'pet',
                'user' => function ($query) {
                    $query->withTrashed();
                }
            ])
            ->where('status', '!=', 'archived');

        // Status filter - default to 'confirmed' when no status is provided
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        } else if (!$status) {
            $query->where('status', 'confirmed');
        }

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_number', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhere('full_name', 'like', "%$search%");
            });
        }

        // Get applications and group by pet
        $applications = $query->orderBy('created_at', $direction)->get();

        // Add overdue attributes to each application
        $applications->each(function ($app) {
            $app->is_overdue = $this->isOverdue($app);
            $app->overdue_days = $this->getOverdueDays($app);
            $app->overdue_message = $this->getOverdueMessage($app);
        });

        // Group applications by pet_id and sort within each group
        $grouped = $applications->groupBy('pet_id')->map(function ($applications) {
            return $applications->sortBy(function ($app) {
                $statusOrder = [
                    'confirmed' => 1,
                    'to be scheduled' => 2,
                    'adoption on-going' => 3,
                    'to be confirmed' => 4,
                    'picked up' => 5,
                    'cancelled' => 6,
                    'rejected' => 7,
                ];

                $order = $statusOrder[$app->status] ?? 8;

                // Priority for confirmed Angeles City residents
                if ($app->status === 'confirmed' && stripos($app->address, 'angeles') !== false) {
                    $order = 0.5; // Highest priority
                }

                return $order;
            })->values();
        });

        // Flatten the grouped applications back to a collection
        $flatApplications = $grouped->flatten(1);

        // Paginate the results
        $perPage = request()->get('per_page', 12);
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentItems = $flatApplications->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginatedApplications = new LengthAwarePaginator(
            $currentItems,
            $flatApplications->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        $paginatedApplications->appends(request()->query());

        return view('admin.adoption-applications', [
            'adoptionApplications' => $paginatedApplications
        ]);
    }

    private function isOverdue($application)
    {
        if ($application->status !== 'adoption on-going' || !$application->pickup_date) {
            return false;
        }

        $pickupDateTime = Carbon::parse($application->pickup_date);
        $now = Carbon::now();

        // Check if more than 24 hours have passed since the pickup date
        return $now->diffInHours($pickupDateTime, false) < -24;
    }

    private function getOverdueDays($application)
    {
        if (!$this->isOverdue($application)) {
            return 0;
        }

        $pickupDateTime = Carbon::parse($application->pickup_date);
        $now = Carbon::now();

        // Calculate full days overdue (rounded down)
        return floor($now->diffInHours($pickupDateTime) / 24);
    }

    private function getOverdueMessage($application)
    {
        if (!$this->isOverdue($application)) {
            return null;
        }

        $days = $this->getOverdueDays($application);

        if ($days === 0) {
            return 'Less than 1 day overdue';
        } elseif ($days === 1) {
            return '1 day overdue';
        } else {
            return "{$days} days overdue";
        }
    }

    public function create(Pet $pet)
    {
        $isPetArchived = $pet->archived_at !== null;

        $hasPendingApplication = AdoptionApplication::where('user_id', Auth::id())
            ->whereIn('status', ['to be confirmed', 'confirmed', 'adoption on-going', 'to be scheduled'])
            ->exists();

        $applicationCount = AdoptionApplication::where('pet_id', $pet->id)
            ->whereNotIn('status', ['archived', 'rejected', 'cancelled'])
            ->count();

        $applicationLimitReached = $applicationCount >= self::APPLICATION_LIMIT;

        // Check if pet has been adopted or is selected for adoption
        $adoptionStatus = AdoptionApplication::where('pet_id', $pet->id)
            ->whereIn('status', ['picked up', 'to be scheduled', 'adoption on-going'])
            ->first();

        $isPetAdopted = $adoptionStatus && $adoptionStatus->status === 'picked up';
        $isPetSelectedForAdoption = $adoptionStatus && in_array($adoptionStatus->status, ['to be scheduled', 'adoption on-going']);

        return view('adoption-form', [
            'pet' => $pet,
            'hasPendingApplication' => $hasPendingApplication,
            'applicationLimitReached' => $applicationLimitReached,
            'isPetArchived' => $isPetArchived,
            'isPetAdopted' => $isPetAdopted,
            'isPetSelectedForAdoption' => $isPetSelectedForAdoption
        ]);
    }

    public function store(Request $request, Pet $pet)
    {
        $existingApplication = AdoptionApplication::where('user_id', Auth::id())
            ->whereIn('status', ['to be confirmed', 'confirmed', 'adoption on-going', 'to be scheduled'])
            ->first();

        if ($existingApplication) {
            return back()->with(
                'error_request',
                'You already have a pending adoption application (Transaction #' . $existingApplication->transaction_number . '). ' .
                    'Please wait until your current application is completed or rejected before submitting a new one. ' .
                    'You may also cancel the on-going application to be able to submit an adoption request for a different pet.'
            );
        }

        $applicationCount = AdoptionApplication::where('pet_id', $pet->id)
            ->whereNotIn('status', ['archived', 'rejected', 'cancelled'])
            ->count();

        if ($applicationCount >= self::APPLICATION_LIMIT) {
            return back()->with(
                'error_request',
                'This pet is no longer accepting applications at the moment. The maximum number of applications has been reached. In the meantime, please browse other available pets for adoption.'
            );
        }

        $validator = Validator::make($request->all(), [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'age' => ['required', 'integer', 'min:18'],
            'birthdate' => [
                'required',
                'date',
                'before_or_equal:today',
                function ($attribute, $value, $fail) use ($request) {
                    $birthdate = new DateTime($value);
                    $today = new DateTime();
                    $age = $today->diff($birthdate)->y;
                    if ($age != $request->age) {
                        $fail('The age does not match the birthdate provided.');
                    }
                }
            ],
            'contact_number' => ['required', 'string', 'regex:/^09\d{9}$/', 'size:11'],
            'address' => ['required', 'string', 'max:500'],
            'civil_status' => ['required', 'string'],
            'citizenship' => ['required', 'string'],
            'occupation' => 'required|string|max:255',
            'reason_for_adoption' => ['required', 'string', 'max:1000'],
            'visit_veterinarian' => ['required', 'string', 'in:Yes,No,Sometimes'],
            'existing_pets' => ['required', 'integer', 'min:0'],
            'valid_id' => ['required', 'file', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:' . self::MAX_IMAGE_SIZE],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('submission_error', 'Failed to submit application. Please check the form for errors.');
        }

        if (AdoptionApplication::where('pet_id', $pet->id)
            ->whereIn('status', ['adoption on-going', 'picked up'])
            ->exists()
        ) {
            return back()->with('error_request', 'This pet is no longer available for adoption.');
        }

        if ($pet->archived_at !== null) {
            return back()->with('error_request', 'This pet is no longer available for adoption.');
        }

        $validated = $validator->validated();

        $validated['full_name'] = ucwords(strtolower(trim($validated['full_name'])));
        $validated['email'] = strtolower(trim($validated['email']));
        $validated['address'] = ucfirst(trim($validated['address']));
        $validated['civil_status'] = ucfirst(trim($validated['civil_status']));
        $validated['citizenship'] = ucfirst(strtolower(trim($validated['citizenship'])));
        $validated['occupation'] = ucfirst(strtolower(trim($validated['occupation'])));
        $validated['reason_for_adoption'] = trim($validated['reason_for_adoption']);
        $validated['transaction_number'] = $this->generateUniqueTransactionNumber();

        // Optimize and upload valid ID
        $validIdPath = $this->optimizeAndStoreImage($request->file('valid_id'), $validated['email'], $validated['transaction_number']);
        $validated['valid_id'] = $validIdPath;

        $application = AdoptionApplication::create([
            'user_id' => Auth::id(),
            'pet_id' => $pet->id,
            ...$validated,
        ]);

        $application->user->notify(new AdoptionStatusNotification($application->id));

        return back()->with(
            'success',
            'Adoption application submitted successfully! Please check your email to confirm your application within 24 hours. ' .
                'You can visit the <a href="/transactions/adoption-status" class="text-blue-500">Transactions</a> ' .
                'page to track your application. You may resend the confirmation email if you did not receive it.'
        );
    }

    public function confirmApplication($application)
    {
        $application = AdoptionApplication::where('id', $application)
            ->where('status', 'to be confirmed')
            ->first();

        if (!$application) {
            return response()->view('confirmation-result', [
                'success' => false,
                'message' => 'Invalid or already confirmed application.'
            ]);
        }

        if ($application->created_at->diffInHours(now()) > 24) {
            $application->update([
                'status' => 'rejected',
                'reject_reason' => 'Application expired - not confirmed within 24 hours'
            ]);

            return response()->view('confirmation-result', [
                'success' => false,
                'message' => 'This confirmation link has expired. Please submit a new application.'
            ]);
        }

        $application->update(['status' => 'confirmed']);
        $application->user->notify(new AdoptionStatusNotification($application->id));

        return response()->view('confirmation-result', [
            'success' => true,
            'message' => 'Your adoption application has been successfully confirmed!',
            'type' => 'adoption'
        ]);
    }

    public function moveToSchedule(Request $request)
    {
        $request->validate([
            'application_id' => ['required', 'exists:adoption_applications,id']
        ]);

        // Include trashed applications when finding
        $application = AdoptionApplication::withTrashed()
            ->with(['user' => function ($q) {
                $q->withTrashed();
            }, 'pet'])
            ->findOrFail($request->application_id);

        if ($application->status !== 'confirmed') {
            return redirect()->back()->with('error', 'Only confirmed applications can be moved to scheduling.');
        }

        $oldStatus = $application->status;
        $application->update(['status' => 'to be scheduled']);

        $otherApplications = AdoptionApplication::where('pet_id', $application->pet_id)
            ->where('id', '!=', $application->id)
            ->whereIn('status', ['confirmed', 'to be confirmed'])
            ->get();

        $rejectedApplications = [];
        $rejectedCount = 0;
        foreach ($otherApplications as $otherApp) {
            $otherApp->update([
                'status' => 'rejected',
                'reject_reason' => 'Another applicant has been selected to move forward with the adoption process.'
            ]);

            $otherApp->user->notify(new AdoptionStatusNotification($otherApp->id));
            $rejectedApplications[] = $otherApp->transaction_number;
            $rejectedCount++;
        }

        $application->user->notify(new AdoptionStatusNotification($application->id));

        // Record audit trail with bulk rejection details
        $this->recordAuditTrail(
            'move_to_schedule',
            "Moved adoption application #{$application->transaction_number} to scheduling and rejected {$rejectedCount} other applications",
            [
                'application_id' => $application->id,
                'transaction_number' => $application->transaction_number,
                'pet_id' => $application->pet_id,
                'pet_name' => $application->pet->pet_name,
                'applicant_name' => $application->full_name,
                'old_status' => $oldStatus,
                'new_status' => 'to be scheduled',
                'rejected_other_applications' => $rejectedCount,
                'rejected_transaction_numbers' => $rejectedApplications,
                'bulk_rejection_reason' => 'Another applicant has been selected to move forward with the adoption process.'
            ],
            $request
        );

        $message = $rejectedCount > 0
            ? "Application moved to scheduling for pickup. Emails have been sent to the selected applicant and {$rejectedCount} other applicant(s)."
            : "Application moved to scheduling pickup. Email has been sent to the selected applicant.";

        return redirect()->back()->with('success', $message);
    }

    public function markAsPickedUp(Request $request)
    {
        // Include trashed applications when finding
        $application = AdoptionApplication::withTrashed()
            ->with(['pet', 'user' => function ($q) {
                $q->withTrashed();
            }])
            ->findOrFail($request->application_id);

        if ($application->status !== 'adoption on-going') {
            return redirect()->back()->with('error', 'Invalid status change.');
        }

        $oldStatus = $application->status;
        $application->update(['status' => 'picked up', 'pickup_date' => now()]);
        $application->user->notify(new AdoptionStatusNotification($application->id));

        // Get user count for bulk notification
        $userCount = \App\Models\User::where('id', '!=', $application->user_id)->count();

        \App\Models\User::where('id', '!=', $application->user_id)
            ->chunkById(500, function ($users) use ($application) {
                Notification::send($users, new PetAdoptionAnnouncement($application->pet));
            });

        // Record audit trail with bulk notification details
        $this->recordAuditTrail(
            'mark_picked_up',
            "Marked adoption application #{$application->transaction_number} as picked up and sent adoption announcement to {$userCount} users",
            [
                'application_id' => $application->id,
                'transaction_number' => $application->transaction_number,
                'pet_id' => $application->pet_id,
                'pet_name' => $application->pet->pet_name,
                'applicant_name' => $application->full_name,
                'old_status' => $oldStatus,
                'new_status' => 'picked up',
                'pickup_date' => now()->format('Y-m-d H:i:s'),
                'bulk_notification_count' => $userCount,
                'notification_type' => 'pet_adoption_announcement'
            ],
            $request
        );

        return redirect()->back()->with('success', 'Adoption marked as completed and notifications sent.');
    }

    public function reject(Request $request)
    {
        $request->validate([
            'application_id' => ['required', 'exists:adoption_applications,id'],
            'reject_reason' => ['required', 'string', 'max:500'],
        ]);

        // Include trashed applications when finding
        $application = AdoptionApplication::withTrashed()
            ->with(['user' => function ($q) {
                $q->withTrashed();
            }, 'pet'])
            ->findOrFail($request->application_id);

        $oldStatus = $application->status;

        // Check if this was a "to be scheduled" or "adoption on-going" application being rejected
        $wasSelectedApplicant = in_array($oldStatus, ['to be scheduled', 'adoption on-going']);

        $application->update([
            'status' => 'rejected',
            'reject_reason' => $request->reject_reason,
        ]);

        // Record audit trail
        $this->recordAuditTrail(
            'reject_adoption',
            "Rejected adoption application #{$application->transaction_number}",
            [
                'application_id' => $application->id,
                'transaction_number' => $application->transaction_number,
                'pet_id' => $application->pet_id,
                'pet_name' => $application->pet->pet_name,
                'applicant_name' => $application->full_name,
                'old_status' => $oldStatus,
                'new_status' => 'rejected',
                'reject_reason' => $request->reject_reason
            ],
            $request
        );

        $application->user->notify(new AdoptionStatusNotification($application->id));

        if ($wasSelectedApplicant) {
            $notifiedCount = $this->notifyPreviouslyRejectedApplicants($application);
            $message = $notifiedCount > 0
                ? "Adoption application rejected. {$notifiedCount} previously rejected applicant(s) have been notified that this pet is available again."
                : "Adoption application rejected.";
            return redirect()->back()->with('success', $message);
        }

        return redirect()->back()->with('success', 'Adoption application rejected.');
    }

    /**
     * Notify applicants who were rejected because another applicant was selected
     */
    private function notifyPreviouslyRejectedApplicants($rejectedApplication)
    {
        // Find all applicants who were rejected with the specific reason
        $previouslyRejectedApplicants = AdoptionApplication::with('user')
            ->where('pet_id', $rejectedApplication->pet_id)
            ->where('id', '!=', $rejectedApplication->id)
            ->where('status', 'rejected')
            ->where('reject_reason', 'Another applicant has been selected to move forward with the adoption process.')
            ->get();

        $notifiedCount = 0;
        foreach ($previouslyRejectedApplicants as $applicant) {
            // Only notify if the pet is still available and not archived
            if ($rejectedApplication->pet && !$rejectedApplication->pet->archived_at) {
                $applicant->user->notify(
                    new PetAvailableAgainNotification(
                        $rejectedApplication->pet_id,
                        $rejectedApplication->pet->pet_name ?? 'a pet you were interested in'
                    )
                );
                $notifiedCount++;
            }
        }

        // Update audit trail to include notification info
        if ($notifiedCount > 0) {
            $this->recordAuditTrail(
                'notify_rejected_applicants',
                "Notified {$notifiedCount} previously rejected applicants about pet availability",
                [
                    'pet_id' => $rejectedApplication->pet_id,
                    'pet_name' => $rejectedApplication->pet->pet_name,
                    'notified_count' => $notifiedCount,
                    'rejected_application_id' => $rejectedApplication->id
                ],
                request()
            );
        }

        return $notifiedCount;
    }

    public function cancel(Request $request, AdoptionApplication $application)
    {
        if (!in_array($application->status, ['to be confirmed', 'confirmed', 'to be scheduled', 'adoption on-going'])) {
            return redirect()->back()->with('error', 'This application cannot be cancelled in its current status.');
        }

        $previousStatus = $application->status;
        $cancelReason = $request->cancel_reason ?? 'User requested cancellation';

        $oldStatus = $application->status;
        $application->update([
            'previous_status' => $previousStatus,
            'status' => 'cancelled',
            'reject_reason' => $cancelReason,
        ]);

        $application->user->notify(new AdoptionStatusNotification($application->id));

        // Record audit trail
        $this->recordAuditTrail(
            'cancel_adoption',
            "Cancelled adoption application #{$application->transaction_number}",
            [
                'application_id' => $application->id,
                'transaction_number' => $application->transaction_number,
                'old_status' => $oldStatus,
                'new_status' => 'cancelled'
            ],
            $request
        );

        return redirect()->back()->with('success', 'Adoption application cancelled successfully.');
    }

    public function archive(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:adoption_applications,id'
        ]);

        // Include trashed applications when finding
        $application = AdoptionApplication::withTrashed()->findOrFail($request->application_id);

        if (!in_array($application->status, ['picked up', 'rejected', 'cancelled'])) {
            return redirect()->back()->with('error', 'Only completed, rejected, or cancelled adoptions can be archived.');
        }

        $oldStatus = $application->status;
        $application->update([
            'previous_status' => $application->status,
            'status' => 'archived'
        ]);

        // Record audit trail
        $this->recordAuditTrail(
            'archive_adoption',
            "Archived adoption application #{$application->transaction_number}",
            [
                'application_id' => $application->id,
                'transaction_number' => $application->transaction_number,
                'old_status' => $oldStatus,
                'new_status' => 'archived'
            ],
            $request
        );

        return redirect()->back()->with('success', 'Adoption application archived.');
    }

    public function unarchive(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:adoption_applications,id'
        ]);

        // Include trashed applications when finding
        $application = AdoptionApplication::withTrashed()->findOrFail($request->application_id);

        if ($application->status !== 'archived') {
            return redirect()->back()->with('error', 'Only archived applications can be unarchived.');
        }

        if (!$application->previous_status) {
            return redirect()->back()->with('error', 'Cannot unarchive application: previous status not found.');
        }

        $oldStatus = $application->status;
        $application->update([
            'status' => $application->previous_status,
            'previous_status' => null
        ]);

        // Record audit trail
        $this->recordAuditTrail(
            'unarchive_adoption',
            "Unarchived adoption application #{$application->transaction_number}",
            [
                'application_id' => $application->id,
                'transaction_number' => $application->transaction_number,
                'old_status' => $oldStatus,
                'new_status' => $application->status
            ],
            $request
        );

        return redirect()->back()->with('success', 'Adoption application unarchived successfully.');
    }

    private function generateUniqueTransactionNumber()
    {
        do {
            $date = now()->format('Ymd');
            $random = strtoupper(Str::random(3)) . rand(100, 999);
            $transactionNumber = "AP{$date}{$random}";
        } while (AdoptionApplication::where('transaction_number', $transactionNumber)->exists());

        return $transactionNumber;
    }

    public function resendEmail($id)
    {
        $application = AdoptionApplication::findOrFail($id);

        // Rate limiting: Check if user has sent email recently
        $cacheKey = 'resend_adoption_email_' . $application->id;
        if (Cache::has($cacheKey)) {
            $remainingSeconds = Cache::get($cacheKey) - now()->timestamp;
            return back()->with('error', "Please wait {$remainingSeconds} seconds before resending the email.");
        }

        $application->user->notify(new AdoptionStatusNotification($application->id));

        // Set cooldown for 60 seconds
        Cache::put($cacheKey, now()->addMinute()->timestamp, now()->addMinute());

        return back()->with('success', 'Confirmation email resent successfully.');
    }

    public function scheduleVisit(Request $request, $id)
    {
        // Include trashed applications when finding
        $application = AdoptionApplication::withTrashed()
            ->with(['user' => function ($q) {
                $q->withTrashed();
            }, 'pet'])
            ->findOrFail($id);

        $validated = $request->validate([
            'pickup_date' => [
                'required',
                'date',
                'after:today',
                function ($attribute, $value, $fail) {
                    $selectedDate = Carbon::parse($value);
                    if ($selectedDate->isWeekend()) {
                        $fail('Weekends are not allowed. Please select a weekday (Monday-Friday).');
                    }
                }
            ]
        ]);

        $pickupDate = Carbon::parse($validated['pickup_date']);

        $start = Carbon::now();
        $end = $start->copy();
        $businessDays = 0;

        while ($businessDays < 7) {
            if (!$end->isWeekend()) {
                $businessDays++;
            }
            if ($businessDays < 7) {
                $end->addDay();
            }
        }

        if ($pickupDate->gt($end)) {
            return redirect()->back()->withErrors([
                'pickup_date' => 'Date must be within 7 business days from today.'
            ]);
        }

        $oldStatus = $application->status;
        $application->pickup_date = $pickupDate;
        $application->status = 'adoption on-going';
        $application->save();

        $application->user->notify(new AdoptionStatusNotification($application->id));

        // Record audit trail
        $this->recordAuditTrail(
            'schedule_visit',
            "Scheduled pickup for adoption application #{$application->transaction_number} on {$pickupDate->format('M d, Y')}",
            [
                'application_id' => $application->id,
                'transaction_number' => $application->transaction_number,
                'pet_id' => $application->pet_id,
                'pet_name' => $application->pet->pet_name,
                'applicant_name' => $application->full_name,
                'old_status' => $oldStatus,
                'new_status' => 'adoption on-going',
                'pickup_date' => $pickupDate->format('Y-m-d H:i:s')
            ],
            $request
        );

        return redirect()->back()->with('success', 'Pickup date scheduled successfully!');
    }

    /**
     * Add admin note to adoption application
     */
    public function addNote(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:adoption_applications,id',
            'note' => 'required|string|max:1000'
        ]);

        // Include trashed applications when finding
        $application = AdoptionApplication::withTrashed()->findOrFail($request->application_id);

        // Allow notes on on-going, picked up, AND archived applications
        if (!in_array($application->status, ['adoption on-going', 'picked up', 'archived'])) {
            return redirect()->back()->with('error', 'Notes can only be added to on-going, completed, or archived adoptions.');
        }

        // Get existing notes or initialize empty array
        $adminNotes = $application->admin_notes ? json_decode($application->admin_notes, true) : [];

        // Add new note
        $adminNotes[] = [
            'note' => $request->note,
            'admin_name' => Auth::user()->email ?? 'Admin',
            'admin_id' => Auth::id(),
            'created_at' => now()->toDateTimeString()
        ];

        // Save notes
        $application->admin_notes = json_encode($adminNotes);
        $application->save();

        // Record audit trail
        $this->recordAuditTrail(
            'add_adoption_note',
            "Added note to adoption application #{$application->transaction_number}",
            [
                'application_id' => $application->id,
                'transaction_number' => $application->transaction_number,
                'note_preview' => substr($request->note, 0, 100) . (strlen($request->note) > 100 ? '...' : '')
            ],
            $request
        );

        return redirect()->back()->with('success', 'Admin note added successfully.');
    }

    /**
     * Optimize and store uploaded image with reduced file size using Intervention Image
     */
    private function optimizeAndStoreImage($imageFile, $email, $transactionNumber)
    {
        // Create image instance using ImageManager with Driver
        $manager = new ImageManager(new Driver());
        $image = $manager->read($imageFile);

        $filename = str_replace(' ', '_', $email) . '_' . $transactionNumber . '.webp';

        // Optimize image dimensions
        $this->optimizeImageDimensions($image);

        // Encode as WebP with quality setting for best compression
        $optimizedImage = $image->toWebp(self::IMAGE_QUALITY);

        // Store the optimized image
        $path = 'valid_ids/' . $filename;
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

    public function destroy(AdoptionApplication $application)
    {
        // This uses route model binding, manually find with trashed
        $application = AdoptionApplication::withTrashed()->findOrFail($application->id);

        if ($application->valid_id) {
            Storage::disk('public')->delete($application->valid_id);
        }

        // Force delete if already soft-deleted, otherwise soft delete
        if ($application->trashed()) {
            $application->forceDelete();
        } else {
            $application->delete();
        }

        return redirect()->back()->with('success', 'Adoption request deleted successfully.');
    }
}

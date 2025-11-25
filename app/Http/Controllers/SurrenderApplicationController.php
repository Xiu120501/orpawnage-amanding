<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\SurrenderApplication;
use App\Notifications\SurrenderStatusNotification;
use App\Traits\Auditable;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class SurrenderApplicationController extends Controller
{
  use Auditable;

  const MAX_IMAGE_SIZE = 1024;
  const IMAGE_QUALITY = 85;
  const MAX_IMAGE_WIDTH = 1200;
  const MAX_IMAGE_HEIGHT = 1200;

  // Admin
  public function index()
  {
    $sort = request('sort', 'created_at');
    $direction = request('direction', 'desc');
    $status = request('status');
    $search = request('search');

    $allowedSorts = ['created_at', 'pet_number', 'species', 'age', 'sex', 'color', 'status'];
    if (!in_array($sort, $allowedSorts)) {
      $sort = 'created_at';
    }

    // FIXED: Do NOT use withTrashed() on the main model
    // Only include withTrashed() on the user relationship
    $query = SurrenderApplication::query()
      ->with(['user' => function ($query) {
        $query->withTrashed(); // Include soft deleted users
      }])
      ->where('status', '!=', 'archived')
      ->orderBy($sort, $direction);

    // Status filter - default to 'confirmed' when no status is provided
    if ($status && $status !== 'all') {
      $query->where('status', $status);
    } else if (!$status) {
      // When no status is provided, default to 'confirmed'
      $query->where('status', 'confirmed');
    }

    if ($search) {
      $query->where(function ($q) use ($search) {
        $q->where('transaction_number', 'like', "%$search%")
          ->orWhere('email', 'like', "%$search%")
          ->orWhere('full_name', 'like', "%$search%");
      });
    }

    $perPage = request()->get('per_page', 12);
    $applications = $query->paginate($perPage);

    return view('admin.surrender-applications', ['surrenderApplications' => $applications]);
  }

  public function create(Pet $pet)
  {
    return view('surrender', [
      'pet' => $pet
    ]);
  }

  public function store(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'full_name' => ['required', 'string', 'max:255'],
      'email' => ['required', 'email', 'max:255'],
      'birthdate' => ['required', 'date', 'before_or_equal:today'],
      'age' => ['required', 'integer', 'min:18'],
      'contact_number' => ['required', 'string', 'regex:/^09\d{9}$/', 'size:11'],
      'address' => ['required', 'string', 'max:500'],
      'civil_status' => ['required', 'string'],
      'citizenship' => ['required', 'string'],

      // New animal type validation
      'animal_type' => ['required', 'string', 'in:domestic,wild_endangered_other'],
      'species' => ['required', 'string', 'max:255'],
      'pet_name' => ['nullable', 'string', 'max:255'],
      'breed' => ['nullable', 'string', 'max:255'],
      'sex' => ['required', 'string', 'in:Male,Female,Unknown'],
      'reason' => ['required', 'string', 'max:1000'],
      'valid_id' => ['required', 'file', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:' . self::MAX_IMAGE_SIZE],
      'animal_photos' => ['required', 'array', 'max:5'],
      'animal_photos.*' => ['file', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:' . self::MAX_IMAGE_SIZE],
      'declaration' => ['required', 'accepted'],
    ]);

    // Add custom validation for species based on animal type
    $validator->after(function ($validator) use ($request) {
      if ($request->animal_type === 'domestic' && !in_array($request->species, ['Cat', 'Dog'])) {
        $validator->errors()->add('species', 'For domestic animals, please select either Cat or Dog.');
      }

      if ($request->birthdate) {
        $birthdate = new \DateTime($request->birthdate);
        $today = new \DateTime();
        $calculatedAge = $today->diff($birthdate)->y;

        if ($calculatedAge != $request->age) {
          $validator->errors()->add('age', 'The age does not match the birthdate provided.');
        }
      }

      $totalSize = 0;
      if ($request->hasFile('valid_id')) {
        $totalSize += $request->file('valid_id')->getSize();
      }
      if ($request->hasFile('animal_photos')) {
        foreach ($request->file('animal_photos') as $photo) {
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
        ->with('submission_error', 'Failed to submit application. Please check the form for errors.');
    }

    $validated = $validator->validated();

    $validated['full_name'] = ucwords(strtolower(trim($validated['full_name'])));
    $validated['email'] = strtolower(trim($validated['email']));
    $validated['address'] = ucfirst(trim($validated['address']));
    $validated['civil_status'] = ucfirst(trim($validated['civil_status']));
    $validated['citizenship'] = ucfirst(strtolower(trim($validated['citizenship'])));
    $validated['reason'] = trim($validated['reason']);
    $validated['transaction_number'] = $this->generateUniqueTransactionNumber();

    // Optimize and upload valid ID
    $validIdPath = $this->optimizeAndStoreImage($request->file('valid_id'), $validated['email'], $validated['transaction_number']);
    $validated['valid_id_path'] = $validIdPath;

    // Optimize and upload animal photos
    $animalPhotos = [];
    foreach ($request->file('animal_photos') as $index => $photo) {
      $photoPath = $this->optimizeAndStoreAnimalPhoto($photo, $validated['transaction_number'], $index);
      $animalPhotos[] = $photoPath;
    }
    $validated['animal_photos'] = json_encode($animalPhotos);

    $application = SurrenderApplication::create([
      'user_id' => Auth::id(),
      'full_name' => $validated['full_name'],
      'email' => $validated['email'],
      'birthdate' => $validated['birthdate'],
      'age' => $validated['age'],
      'contact_number' => $validated['contact_number'],
      'address' => $validated['address'],
      'civil_status' => $validated['civil_status'],
      'citizenship' => $validated['citizenship'],
      'pet_name' => $validated['pet_name'] ?? null,
      'species' => $validated['species'],
      'breed' => $validated['breed'] ?? null,
      'sex' => $validated['sex'],
      'reason' => $validated['reason'],
      'valid_id_path' => $validated['valid_id_path'],
      'animal_photos' => $validated['animal_photos'],
      'transaction_number' => $validated['transaction_number'],
    ]);

    $application->user->notify(new SurrenderStatusNotification($application->id));

    return back()->with(
      'success',
      'Surrender application submitted successfully! Please check your email to confirm your application within 24 hours. ' .
        'You can visit the <a href="/transactions/surrender-status" class="text-blue-500">Transactions</a> page to track your application. ' .
        'You may resend the confirmation email if you did not receive it.'
    );
  }

  public function confirmApplication($id)
  {
    $application = SurrenderApplication::where('id', $id)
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

    $application->status = 'confirmed';
    $application->confirmed_at = now();
    $application->save();

    $application->user->notify(new SurrenderStatusNotification($application->id));

    return response()->view('confirmation-result', [
      'success' => true,
      'message' => 'Your surrender application has been successfully confirmed!',
      'type' => 'surrender'
    ]);
  }

  /**
   * Confirm surrender application with admin notes
   */
  public function confirmWithNotes(Request $request)
  {
    $request->validate([
      'application_id' => ['required', 'exists:surrender_applications,id'],
      'note' => ['required', 'string', 'max:1000'],
    ]);

    $application = SurrenderApplication::with(['user'])->findOrFail($request->application_id);

    if ($application->status !== 'to be confirmed') {
      return redirect()->back()->with('error', 'Application must be in "to be confirmed" status.');
    }

    // Get existing notes or initialize empty array
    $adminNotes = $application->admin_notes ? json_decode($application->admin_notes, true) : [];

    // Add confirmation note
    $adminNotes[] = [
      'note' => $request->note,
      'admin_name' => Auth::user()->email ?? 'Admin',
      'admin_id' => Auth::id(),
      'created_at' => now()->toDateTimeString(),
      'type' => 'confirmation'
    ];

    // Update application
    $oldStatus = $application->status;
    $application->update([
      'status' => 'confirmed',
      'confirmed_at' => now(),
      'admin_notes' => json_encode($adminNotes)
    ]);

    $application->user->notify(new SurrenderStatusNotification($application->id));

    // Record audit trail
    $this->recordAuditTrail(
      'confirm_surrender',
      "Confirmed surrender application #{$application->transaction_number} with notes",
      [
        'application_id' => $application->id,
        'transaction_number' => $application->transaction_number,
        'applicant_name' => $application->full_name,
        'old_status' => $oldStatus,
        'new_status' => 'confirmed',
        'note_preview' => substr($request->note, 0, 100) . (strlen($request->note) > 100 ? '...' : '')
      ],
      $request
    );

    return redirect()->back()->with('success', 'Application confirmed with notes.');
  }

  /**
   * Add admin note to surrender application
   */
  public function addNote(Request $request)
  {
    $request->validate([
      'application_id' => ['required', 'exists:surrender_applications,id'],
      'note' => ['required', 'string', 'max:1000'],
    ]);

    $application = SurrenderApplication::findOrFail($request->application_id);

    // Ensure only confirmed and completed applications can have notes
    if (!in_array($application->status, ['confirmed', 'completed'])) {
      return redirect()->back()->with('error', 'Notes can only be added to confirmed or completed surrenders.');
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
      'add_surrender_note',
      "Added note to surrender application #{$application->transaction_number}",
      [
        'application_id' => $application->id,
        'transaction_number' => $application->transaction_number,
        'applicant_name' => $application->full_name,
        'note_preview' => substr($request->note, 0, 100) . (strlen($request->note) > 100 ? '...' : '')
      ],
      $request
    );


    return redirect()->back()->with('success', 'Admin note added successfully.');
  }

  public function markAsCompleted(Request $request)
  {
    $application = SurrenderApplication::with(['user'])->findOrFail($request->application_id);

    if ($application->status !== 'confirmed') {
      return redirect()->back()->with('error', 'Invalid status change.');
    }

    $oldStatus = $application->status;
    $application->update(['status' => 'completed']);
    $application->user->notify(new SurrenderStatusNotification($application->id));

    // Record audit trail
    $this->recordAuditTrail(
      'complete_surrender',
      "Marked surrender application #{$application->transaction_number} as completed",
      [
        'application_id' => $application->id,
        'transaction_number' => $application->transaction_number,
        'applicant_name' => $application->full_name,
        'old_status' => $oldStatus,
        'new_status' => 'completed'
      ],
      $request
    );

    return redirect()->back()->with('success', 'Surrender marked as completed and notification sent.');
  }

  public function reject(Request $request)
  {
    $request->validate([
      'application_id' => ['required', 'exists:surrender_applications,id'],
      'reject_reason' => ['required', 'string', 'max:500'],
    ]);

    $application = SurrenderApplication::with(['user'])->findOrFail($request->application_id);

    $oldStatus = $application->status;
    $application->update([
      'status' => 'rejected',
      'reject_reason' => $request->reject_reason,
    ]);

    $application->user->notify(new SurrenderStatusNotification($application->id));

    // Record audit trail
    $this->recordAuditTrail(
      'reject_surrender',
      "Rejected surrender application #{$application->transaction_number}",
      [
        'application_id' => $application->id,
        'transaction_number' => $application->transaction_number,
        'applicant_name' => $application->full_name,
        'old_status' => $oldStatus,
        'new_status' => 'rejected',
        'reject_reason' => $request->reject_reason
      ],
      $request
    );

    return redirect()->back()->with('success', 'Surrender application rejected.');
  }

  public function archive(Request $request)
  {
    $request->validate([
      'application_id' => 'required|exists:surrender_applications,id'
    ]);

    $application = SurrenderApplication::findOrFail($request->application_id);

    if (!in_array($application->status, ['completed', 'rejected'])) {
      return redirect()->back()->with('error', 'Only completed or rejected surrenders can be archived.');
    }

    $oldStatus = $application->status;
    $application->update([
      'previous_status' => $application->status,
      'status' => 'archived'
    ]);

    // Record audit trail
    $this->recordAuditTrail(
      'archive_surrender',
      "Archived surrender application #{$application->transaction_number}",
      [
        'application_id' => $application->id,
        'transaction_number' => $application->transaction_number,
        'old_status' => $oldStatus,
        'new_status' => 'archived'
      ],
      $request
    );


    return redirect()->back()->with('success', 'Surrender application archived.');
  }

  public function unarchive(Request $request)
  {
    $request->validate([
      'application_id' => 'required|exists:surrender_applications,id'
    ]);

    $application = SurrenderApplication::findOrFail($request->application_id);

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
      'unarchive_surrender',
      "Unarchived surrender application #{$application->transaction_number}",
      [
        'application_id' => $application->id,
        'transaction_number' => $application->transaction_number,
        'old_status' => $oldStatus,
        'new_status' => $application->status
      ],
      $request
    );

    return redirect()->back()->with('success', 'Surrender application unarchived successfully.');
  }

  public function resendEmail($id)
  {
    $application = SurrenderApplication::findOrFail($id);
    $application->user->notify(new SurrenderStatusNotification($application->id));

    return back()->with('success', 'Confirmation email resent successfully.');
  }

  public function destroy(SurrenderApplication $application)
  {
    if ($application->valid_id_path) {
      Storage::disk('public')->delete($application->valid_id_path);
    }
    if ($application->animal_photos) {
      $photos = json_decode($application->animal_photos);
      foreach ($photos as $photo) {
        Storage::disk('public')->delete($photo);
      }
    }

    $application->delete();

    return redirect()->back()->with('success', 'Surrender request deleted successfully.');
  }

  private function generateUniqueTransactionNumber()
  {
    do {
      $date = now()->format('Ymd');
      $random = strtoupper(Str::random(3)) . rand(100, 999);
      $transactionNumber = "SR{$date}{$random}";
    } while (SurrenderApplication::where('transaction_number', $transactionNumber)->exists());

    return $transactionNumber;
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
   * Optimize and store animal photo with reduced file size
   */
  private function optimizeAndStoreAnimalPhoto($imageFile, $transactionNumber, $index)
  {
    // Create image instance using ImageManager with Driver
    $manager = new ImageManager(new Driver());
    $image = $manager->read($imageFile);

    $filename = "animal_photo_{$transactionNumber}_{$index}.webp";

    // Optimize image dimensions
    $this->optimizeImageDimensions($image);

    // Encode as WebP with quality setting for best compression
    $optimizedImage = $image->toWebp(self::IMAGE_QUALITY);

    // Store the optimized image
    $path = 'surrender_animal_photos/' . $filename;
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

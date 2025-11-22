<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Notifications\PetCardNotification;
use App\Traits\Auditable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdoptionCertificateController extends Controller
{
  use Auditable;

  /**
   * Upload and attach Pet Card to adoption application
   */
  public function attachPetCard(Request $request)
  {
    $request->validate([
      'application_id' => 'required|exists:adoption_applications,id',
      'pet_card' => 'required|file|mimes:pdf|max:15360' // 5MB max
    ]);

    $application = AdoptionApplication::with(['pet', 'user'])
      ->where('id', $request->application_id)
      ->where('status', 'picked up')
      ->firstOrFail();

    // Delete old pet card if exists
    if ($application->pet_card_path) {
      Storage::disk('public')->delete($application->pet_card_path);
    }

    // Store new pet card
    $file = $request->file('pet_card');
    $filename = 'pet_card_' . $application->transaction_number . '_' . time() . '.pdf';
    $path = $file->storeAs('pet_cards', $filename, 'public');

    // Update application
    $application->update(['pet_card_path' => $path]);

    // Record audit trail
    $this->recordAuditTrail(
      'attach_pet_card',
      "Attached pet card for application #{$application->transaction_number}",
      [
        'application_id' => $application->id,
        'transaction_number' => $application->transaction_number,
        'pet_name' => $application->pet->pet_name,
        'file_path' => $path
      ],
      $request
    );

    // Notify only the adopter (site notification + email depending on channels configured)
    // This ensures a notification is created for the specific user on that record.
    try {
      $application->user->notify(new PetCardNotification($application));
    } catch (\Exception $e) {
      // Log or handle notification failure silently; admin still gets the success message
    }

    return redirect()->back()->with('success', 'Pet card attached successfully!');
  }

  /**
   * Email Pet Card to the adopter
   */
  public function emailPetCard(Request $request)
  {
    $request->validate([
      'application_id' => 'required|exists:adoption_applications,id'
    ]);

    $application = AdoptionApplication::with(['pet', 'user'])
      ->where('id', $request->application_id)
      ->where('status', 'picked up')
      ->firstOrFail();

    if (!$application->pet_card_path || !Storage::disk('public')->exists($application->pet_card_path)) {
      return redirect()->back()->with('error', 'No pet card attached to this application.');
    }

    // Send email with pet card attachment
    $application->user->notify(new PetCardNotification($application));

    // Record audit trail
    $this->recordAuditTrail(
      'email_pet_card',
      "Emailed pet card for application #{$application->transaction_number}",
      [
        'application_id' => $application->id,
        'transaction_number' => $application->transaction_number,
        'pet_name' => $application->pet->pet_name,
        'adopter_email' => $application->user->email
      ],
      $request
    );

    return redirect()->back()->with('success', 'Pet card emailed to ' . $application->email . ' successfully!');
  }

  /**
   * Download Pet Card (for users) - IDM Compatible
   */
  public function downloadPetCard($application)
  {
    $application = AdoptionApplication::with(['pet', 'user'])
      ->where('id', $application)
      ->where('status', 'picked up')
      ->firstOrFail();

    // Verify the user owns this application
    if (Auth::id() !== $application->user_id) {
      abort(403, 'Unauthorized access to pet card.');
    }

    if (!$application->pet_card_path || !Storage::disk('public')->exists($application->pet_card_path)) {
      abort(404, 'Pet card not found.');
    }

    $filePath = storage_path('app/public/' . $application->pet_card_path);
    $fileContents = file_get_contents($filePath);

    // Generate filename with auto-incrementing number
    $filename = $this->generateIncrementedFilename(
      'Pet_Card_',
      $application->pet->transaction_number,
      'pet_card_downloads',
      $application->transaction_number
    );

    // Get file size for Content-Length header
    $fileSize = strlen($fileContents);

    // Add unique ETag to prevent IDM caching
    $etag = md5($filename . time());

    return response()->stream(
      function () use ($fileContents) {
        echo $fileContents;
      },
      200,
      [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        'Content-Length' => $fileSize,
        'Content-Transfer-Encoding' => 'binary',
        'Accept-Ranges' => 'bytes',
        'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        'Pragma' => 'no-cache',
        'Expires' => '0',
        'ETag' => '"' . $etag . '"',
        'Last-Modified' => gmdate('D, d M Y H:i:s') . ' GMT',
      ]
    );
  }

  /**
   * Delete Pet Card attachment
   */
  public function deletePetCard(Request $request)
  {
    $request->validate([
      'application_id' => 'required|exists:adoption_applications,id'
    ]);

    $application = AdoptionApplication::with(['pet'])
      ->where('id', $request->application_id)
      ->where('status', 'picked up')
      ->firstOrFail();

    if ($application->pet_card_path) {
      Storage::disk('public')->delete($application->pet_card_path);

      $oldPath = $application->pet_card_path;
      $application->update(['pet_card_path' => null]);

      // Record audit trail
      $this->recordAuditTrail(
        'delete_pet_card',
        "Deleted pet card for application #{$application->transaction_number}",
        [
          'application_id' => $application->id,
          'transaction_number' => $application->transaction_number,
          'pet_name' => $application->pet->pet_name,
          'deleted_file_path' => $oldPath
        ],
        $request
      );

      return redirect()->back()->with('success', 'Pet card deleted successfully.');
    }

    return redirect()->back()->with('error', 'No pet card attached to this application.');
  }

  /**
   * Generate safe filename without invalid characters
   */
  private function generateSafeFilename($prefix, $name, $fallback = null)
  {
    $safeName = Str::slug($name);
    $safeName = preg_replace('/[\/\\\\]/', '_', $safeName);
    $safeName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $safeName);

    if (empty($safeName)) {
      $safeName = $fallback ? Str::slug($fallback) : 'document';
    }

    $safeName = substr($safeName, 0, 50);

    return $prefix . $safeName . '.pdf';
  }

  /**
   * Generate filename with auto-incrementing numbers for duplicate downloads
   */
  private function generateIncrementedFilename($prefix, $name, $downloadType, $fallback = null)
  {
    $baseFilename = $this->generateSafeFilename($prefix, $name, $fallback);
    $baseName = pathinfo($baseFilename, PATHINFO_FILENAME);
    $userKey = Auth::id() . '_' . $downloadType . '_' . $baseName;
    $downloadCount = session()->get($userKey, 0);
    session()->put($userKey, $downloadCount + 1);

    if ($downloadCount === 0) {
      return $baseFilename;
    }

    return $baseName . '_' . ($downloadCount + 1) . '.pdf';
  }
}

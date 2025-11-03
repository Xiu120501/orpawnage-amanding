<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Notifications\CertificateNotification;
use App\Traits\Auditable;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdoptionCertificateController extends Controller
{
  use Auditable;

  /**
   * Email both certificate and vaccination card to the adopter
   */
  public function emailCertificates(Request $request)
  {
    $application = AdoptionApplication::with(['pet', 'user'])
      ->where('id', $request->application_id)
      ->where('status', 'picked up')
      ->firstOrFail();

    // Generate both PDFs
    $certificatePdf = $this->generateCertificatePdf($application);
    $vaccinationCardPdf = $this->generateVaccinationCardPdf($application);

    // Send email with attachments
    $application->user->notify(new CertificateNotification(
      $application,
      $certificatePdf,
      $vaccinationCardPdf
    ));

    // Record audit trail
    $this->recordAuditTrail(
      'email_certificates',
      "Emailed adoption certificate and vaccination card for application #{$application->transaction_number}",
      [
        'application_id' => $application->id,
        'transaction_number' => $application->transaction_number,
        'pet_name' => $application->pet->pet_name,
        'adopter_email' => $application->user->email
      ],
      $request
    );

    return redirect()->back()->with('success', 'Certificate and vaccination card emailed to ' . $application->email . ' successfully!');
  }

  /**
   * Download certificate (for users) - IDM Compatible
   */
  public function downloadCertificate($application)
  {
    // The 't' parameter in the URL makes each request unique for IDM
    // but we don't need to use it in the controller

    $application = AdoptionApplication::with(['pet', 'user'])
      ->where('id', $application)
      ->where('status', 'picked up')
      ->firstOrFail();

    // Verify the user owns this application
    if (Auth::id() !== $application->user_id) {
      abort(403, 'Unauthorized access to certificate.');
    }

    $pdf = $this->generateCertificatePdf($application);

    // Generate filename with auto-incrementing number and timestamp
    $filename = $this->generateIncrementedFilename(
      'Adoption_Certificate_',
      $application->transaction_number,
      'certificate_downloads'
    );

    // Get file size for Content-Length header
    $fileSize = strlen($pdf);

    // Add unique ETag to prevent IDM caching
    $etag = md5($filename . time());

    return response()->stream(
      function () use ($pdf) {
        echo $pdf;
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
   * Download vaccination card (for users) - IDM Compatible
   */
  public function downloadVaccinationCard($application)
  {
    // The 't' parameter in the URL makes each request unique for IDM
    // but we don't need to use it in the controller

    $application = AdoptionApplication::with(['pet', 'user'])
      ->where('id', $application)
      ->where('status', 'picked up')
      ->firstOrFail();

    // Verify the user owns this application
    if (Auth::id() !== $application->user_id) {
      abort(403, 'Unauthorized access to vaccination card.');
    }

    $pdf = $this->generateVaccinationCardPdf($application);

    // Generate filename with auto-incrementing number and timestamp
    $filename = $this->generateIncrementedFilename(
      'Vaccination_Card_',
      $application->pet->pet_name,
      'vaccination_downloads',
      $application->transaction_number
    );

    // Get file size for Content-Length header
    $fileSize = strlen($pdf);

    // Add unique ETag to prevent IDM caching
    $etag = md5($filename . time());

    return response()->stream(
      function () use ($pdf) {
        echo $pdf;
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
   * Generate adoption certificate PDF
   */
  private function generateCertificatePdf($application)
  {
    $data = [
      'application' => $application,
      'pet' => $application->pet,
      'adopter' => $application->user,
      'adoption_date' => Carbon::parse($application->pickup_date)->format('F d, Y'),
      'certificate_number' => 'ORP-ADOPT-' . str_pad($application->id, 6, '0', STR_PAD_LEFT),
      'issued_date' => Carbon::now()->format('F d, Y'),
    ];

    return Pdf::loadView('certificates.adoption-certificate', $data)
      ->setPaper('a4', 'landscape')
      ->setOption('enable-local-file-access', true)
      ->output();
  }

  /**
   * Generate vaccination card PDF
   */
  private function generateVaccinationCardPdf($application)
  {
    $data = [
      'application' => $application,
      'pet' => $application->pet,
      'adopter' => $application->user,
      'adoption_date' => Carbon::parse($application->pickup_date)->format('F d, Y'),
      'card_number' => 'ORP-VAC-' . str_pad($application->id, 6, '0', STR_PAD_LEFT),
    ];

    return Pdf::loadView('certificates.vaccination-card', $data)
      ->setPaper('a4', 'landscape')
      ->setOption('enable-local-file-access', true)
      ->output();
  }

  /**
   * Generate safe filename without invalid characters
   */
  private function generateSafeFilename($prefix, $name, $fallback = null)
  {
    // Remove or replace invalid filename characters
    $safeName = Str::slug($name);
    $safeName = preg_replace('/[\/\\\\]/', '_', $safeName);
    $safeName = preg_replace('/[^a-zA-Z0-9_\-\.]/', '', $safeName);

    // If name is empty after cleaning, use fallback
    if (empty($safeName)) {
      $safeName = $fallback ? Str::slug($fallback) : 'document';
    }

    // Limit filename length
    $safeName = substr($safeName, 0, 50);

    return $prefix . $safeName . '.pdf';
  }

  /**
   * Generate filename with auto-incrementing numbers for duplicate downloads
   */
  private function generateIncrementedFilename($prefix, $name, $downloadType, $fallback = null)
  {
    // First, generate the base safe filename
    $baseFilename = $this->generateSafeFilename($prefix, $name, $fallback);

    // Remove the .pdf extension temporarily
    $baseName = pathinfo($baseFilename, PATHINFO_FILENAME);

    // Create a unique key for this user and download type
    $userKey = Auth::id() . '_' . $downloadType . '_' . $baseName;

    // Get or initialize the download count from session
    $downloadCount = session()->get($userKey, 0);

    // Increment the count for next time
    session()->put($userKey, $downloadCount + 1);

    // If it's the first download, use the original name
    if ($downloadCount === 0) {
      return $baseFilename;
    }

    // For subsequent downloads, append _2, _3, etc.
    return $baseName . '_' . ($downloadCount + 1) . '.pdf';
  }
}

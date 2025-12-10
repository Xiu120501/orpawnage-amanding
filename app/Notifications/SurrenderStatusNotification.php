<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;
use App\Models\SurrenderApplication;
use Illuminate\Support\Facades\Log;

class SurrenderStatusNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $applicationId;
  protected $oldSurrenderDate;

  public function __construct($applicationId, $oldSurrenderDate = null)
  {
    $this->applicationId = $applicationId;
    $this->oldSurrenderDate = $oldSurrenderDate;
  }

  public function via($notifiable)
  {
    return ['mail'];
  }

  public function toMail($notifiable)
  {
    $application = SurrenderApplication::findOrFail($this->applicationId);
    $status = $application->status;
    $transactionNumber = $application->transaction_number;
    $animalName = $application->pet_name ?? 'the animal';

    $statusSubjectMap = [
      'to be confirmed' => 'Confirm Your Surrender Application',
      'confirmed' => 'Application Confirmed',
      'to be scheduled' => 'Schedule Your Surrender',
      'surrender on-going' => 'Surrender Scheduled',
      'completed' => 'Completed',
      'rejected' => 'Rejected',
    ];

    $customSubject = $statusSubjectMap[$status] ?? ucwords($status);

    $mailMessage = (new MailMessage)
      ->subject("Surrender Application - {$customSubject} - Transaction #{$transactionNumber}")
      ->greeting('Hello ' . $application->full_name . ',')
      ->line('**Transaction #:** ' . $transactionNumber);

    if ($application->animal_type === 'domestic') {
      $mailMessage->line('**Animal Type:** Domestic Animal (Please bring to our office)');
    } else {
      $mailMessage->line('**Animal Type:** Wild/Endangered/Other (We will arrange retrieval)');
    }

    if ($application->pet_name) {
      $mailMessage->line('**Animal Name:** ' . $application->pet_name);
    }

    $mailMessage->line('**Application Date:** ' . $application->created_at->format('F j, Y'));

    // Add status-specific content
    switch ($status) {
      case 'to be confirmed':
        $mailMessage
          ->line('')
          ->line('We have received your surrender application!')
          ->line('Please confirm within **24 hours** to proceed with the surrender process.')
          ->action('Confirm Application', URL::signedRoute('surrender.confirm', ['id' => $application->id]))
          ->line('**Important:** Failure to confirm within 24 hours will automatically cancel your application.')
          ->line('Thank you for responsibly surrendering your animal.');
        break;

      case 'confirmed':
        $mailMessage->line('');
        if ($application->animal_type === 'domestic') {
          $mailMessage
            ->line('Your surrender application has been **confirmed**!')
            ->line('Our team will now review your application.')
            ->line('')
            ->line('**What to expect next:**')
            ->line('• Our team will review your application')
            ->line('• If approved, you will be asked to schedule a surrender date')
            ->line('• You must schedule within **48 hours** or the application will be cancelled')
            ->line('• Please keep your phone available for any follow-up questions')
            ->line('')
            ->line('Thank you for your patience and for choosing to surrender responsibly!');
        } else {
          $mailMessage
            ->line('Your surrender application has been **confirmed**!')
            ->line('Our team will now contact you to verify the animal and arrange retrieval.')
            ->line('')
            ->line('**What to expect next:**')
            ->line('• Our team will call you to verify the animal details')
            ->line('• We will arrange a retrieval date and time')
            ->line('• Please ensure the animal is accessible when our rescue team arrives')
            ->line('• Keep your phone available for coordination')
            ->line('')
            ->line('Thank you for your patience and for choosing to surrender responsibly!');
        }
        break;

      case 'to be scheduled':
        $mailMessage->line('');
        if ($application->animal_type === 'domestic') {
          $mailMessage
            ->line('Your surrender application has been **approved**!')
            ->line('')
            ->line('**Action Required:** You must schedule your surrender date within **48 hours**. Failure to respond will cancel your application.')
            ->line('')
            ->line('**Available surrender dates:** Within the next 7 business days')
            ->line('**Available time slots:** 8:00 AM to 4:00 PM, Monday to Friday')
            ->line('')
            ->line('**On your scheduled visit, please bring:**')
            ->line('• Valid government ID (matching the one you submitted)')
            ->line('• Your transaction number: **' . $transactionNumber . '**')
            ->line('• The animal you are surrendering')
            ->line('')
            ->line('**During your visit:**')
            ->line('• We will verify your identity and the animal')
            ->line('• Complete the surrender paperwork')
            ->line('• Ensure the animal is in good condition for handover')
            ->line('')
            ->action('Schedule Your Surrender', url('/transactions/surrender-status'))
            ->line('')
            ->line('**Important:** If you don\'t schedule within 48 hours, your application will be automatically cancelled.');
        } else {
          $mailMessage
            ->line('Our rescue team will retrieve the animal soon!')
            ->line('')
            ->line('**Important Information:**')
            ->line('• Our trained rescue team has been notified')
            ->line('• We will contact you shortly to coordinate the retrieval')
            ->line('• Please ensure **' . $animalName . '** is accessible and safe for our team')
            ->line('• Have your transaction number ready: **' . $transactionNumber . '**')
            ->line('')
            ->line('**During the retrieval:**')
            ->line('• Our team will verify your identity')
            ->line('• Assess the animal\'s condition')
            ->line('• Complete the surrender paperwork')
            ->line('• Transport the animal safely to our facility')
            ->line('')
            ->line('**Important:** Please keep your phone available for coordination calls.');
        }
        break;

      case 'surrender on-going':
        $mailMessage->line('');
        if ($application->animal_type === 'domestic') {
          // Safely format the surrender date
          if (!$application->surrender_date) {
            Log::error('Surrender date is null for application', [
              'application_id' => $application->id,
              'transaction_number' => $application->transaction_number
            ]);
            return $mailMessage->line('Error: Surrender date not found. Please contact support.');
          }

          $surrenderDate = \Carbon\Carbon::parse($application->surrender_date);

          $mailMessage
            ->line('Your surrender date has been scheduled!')
            ->line('')
            ->line('**Scheduled Surrender Date:** ' . $surrenderDate->format('F j, Y'))
            ->line('**Location:** Orpawnage Angeles Main Office')
            ->line('')
            ->line('**Please bring on your visit:**')
            ->line('• Valid government-issued ID (matching the one you submitted)')
            ->line('• Your transaction number: **' . $transactionNumber . '**')
            ->line('• **' . $animalName . '** and any medical records if available')
            ->line('')
            ->line('**During your visit:**')
            ->line('• We\'ll verify your identity')
            ->line('• Inspect the animal\'s health condition')
            ->line('• Complete the surrender paperwork')
            ->line('• Provide basic care instructions if needed')
            ->line('')
            ->line('**Important:** If you cannot make your scheduled visit, please contact us immediately to reschedule.');
        } else {
          $mailMessage
            ->line('Our rescue team will retrieve the animal soon!')
            ->line('')
            ->line('**Important Information:**')
            ->line('• Our trained rescue team has been notified')
            ->line('• We will contact you shortly to coordinate the retrieval')
            ->line('• Please ensure **' . $animalName . '** is accessible and safe for our team')
            ->line('• Have your transaction number ready: **' . $transactionNumber . '**')
            ->line('')
            ->line('**During the retrieval:**')
            ->line('• Our team will verify your identity')
            ->line('• Assess the animal\'s condition')
            ->line('• Complete the surrender paperwork')
            ->line('• Transport the animal safely to our facility')
            ->line('')
            ->line('**Important:** Please keep your phone available for coordination calls.');
        }
        break;

      case 'completed':
        $mailMessage
          ->line('')
          ->line('Your surrender process is now **complete**.')
          ->line('')
          ->line('**Completion Date:** ' . $application->updated_at->format('F j, Y'))
          ->line('')
          ->line("Thank you for responsibly surrendering **{$animalName}**.")
          ->line('')
          ->line('We will provide proper care for the animal and work to find it a new home if appropriate.')
          ->line('')
          ->line('If you have any questions about the surrender, please contact us and reference your transaction number.');
        break;

      case 'rejected':
        $mailMessage
          ->line('')
          ->line('We regret to inform you that your surrender application has been **rejected**.')
          ->line('')
          ->line('**Reason for Rejecting:** ' . $application->reject_reason)
          ->line('')
          ->line('For any questions, please contact our office and reference your transaction number.');
        break;
    }

    return $mailMessage
      ->line('')
      ->line('For any questions, please contact us at orpawnagedevelopers@gmail.com and reference your **transaction number**.')
      ->salutation("Thank you,\nOrpawnage Team");
  }
}

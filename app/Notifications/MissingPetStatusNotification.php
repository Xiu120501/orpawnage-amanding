<?php

namespace App\Notifications;

use App\Models\MissingPetReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MissingPetStatusNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $reportId;

  public function __construct(int $reportId)
  {
    $this->reportId = $reportId;
  }

  public function via(object $notifiable): array
  {
    return ['mail'];
  }

  public function toMail(object $notifiable): MailMessage
  {
    $report = MissingPetReport::with('user')->findOrFail($this->reportId);
    $status = $report->status;
    $reportNumber = $report->report_number;

    // Map status to subject line
    $statusSubjectMap = [
      'pending' => 'Report Received',
      'approved' => 'Report Approved and Posted',
      'rejected' => 'Report Rejected',
      'found' => 'Pet Marked as Found',
    ];

    $customSubject = $statusSubjectMap[$status] ?? ucwords($status);

    $mailMessage = (new MailMessage)
      ->subject("Missing Pet Report - {$customSubject} - {$reportNumber}")
      ->greeting('Hello ' . $notifiable->full_name . ',')
      ->line('**Report Number:** ' . $reportNumber)
      ->line('**Pet Name:** ' . $report->pet_name)
      ->line('**Species:** ' . ucfirst($this->report->pet_species ?? 'Other'))
      ->line('**Age:** ' . ($report->pet_age ?? 'Not specified'))
      ->line('**Sex:** ' . ucfirst($report->pet_sex ?? 'Unknown'))
      ->line('**Breed:** ' . ($report->pet_breed ?? 'Not specified'))
      ->line('**Color/Markings:** ' . ($report->pet_color ?? 'Not specified'))
      ->line('**Last Seen:** ' . $report->last_seen_location . ' on ' . \Carbon\Carbon::parse($report->last_seen_date)->format('F j, Y'));

    switch ($status) {
      case 'pending':
        $mailMessage
          ->line('')
          ->line('Thank you for submitting a missing pet report. We understand this is a difficult time, and we appreciate your trust in our system.')
          ->line('')
          ->line('Your report has been received and is under review by our team.')
          ->line('')
          ->line('**What happens next:**')
          ->line('• Our team will review your report within 24-48 hours')
          ->line('• Once approved, your report will be posted on our website')
          ->line('• All registered users will receive an email alert about your missing pet')
          ->line('')
          ->line('You can track the status of your report in the Transactions section of our website.')
          ->action('View Report Status', url('/transactions/missing-status'))
          ->line('')
          ->line('**Additional Help:**')
          ->line('You may also contact us on our official Facebook page at Orpawnage to request posting a poster of your missing pet on our page.')
          ->line('')
          ->line('We hope your pet is found soon.');
        break;

      case 'approved':
        $mailMessage
          ->line('')
          ->line('🎉 Great news! Your missing pet report has been approved and is now posted on our website.')
          ->line('')
          ->line('**Your report has been shared:**')
          ->line('• Posted on our website for public viewing')
          ->line('• Email alerts sent to all registered users in our community')
          ->line('')
          ->line('**Important Features:**')
          ->line('• **Repost every 5 days:** Keep your report at the top of our listings')
          ->line('• **Mark as Found:** Update the status once your pet is reunited with you')
          ->line('')
          ->action('View Your Post', url('/missing-pets-browse/' . $report->slug))
          ->line('')
          ->line('**Additional Reach:**')
          ->line('We recommend posting your missing pet information on the Orpawnage Facebook page for broader community reach.')
          ->line('')
          ->line('We hope your pet is found soon.');
        break;

      case 'rejected':
        $mailMessage
          ->line('')
          ->line('We regret to inform you that your missing pet report has been rejected.');

        if ($report->reject_reason) {
          $mailMessage
            ->line('')
            ->line('**Reason for Rejection:**')
            ->line($report->reject_reason);
        }

        $mailMessage
          ->line('')
          ->line('**Next Steps:**')
          ->line('If you would like to submit a revised report, you may resubmit the post.')
          ->action('View Report Status', url('/transactions/missing-status'))
          ->line('')
          ->line('Thank you for your understanding.');
        break;

      case 'found':
        $mailMessage
          ->line('')
          ->line('🎊 Wonderful news! Your pet has been marked as found!')
          ->line('')
          ->line('We are so happy that **' . $report->pet_name . '** has been reunited with you.')
          ->line('')
          ->line('Your report will no longer appear in active missing pet listings.')
          ->action('View Report Status', url('/transactions/missing-status'))
          ->line('')
          ->line('Thank you for using our service, and congratulations on finding your pet!');
        break;
    }

    return $mailMessage
      ->line('')
      ->line('For any questions, please contact us at orpawnagedevelopers@gmail.com and reference your **report number**.')
      ->salutation("Regards,\nOrpawnage Team");
  }
}

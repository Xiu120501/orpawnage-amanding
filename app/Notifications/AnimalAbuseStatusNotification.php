<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\AnimalAbuseReport;
use Carbon\Carbon;

class AnimalAbuseStatusNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $reportId;

  public function __construct($reportId)
  {
    $this->reportId = $reportId;
  }

  public function via($notifiable)
  {
    return ['mail'];
  }

  public function toMail($notifiable)
  {
    $report = AnimalAbuseReport::findOrFail($this->reportId);
    $incidentDate = Carbon::parse($report->incident_date);
    $displayName = $report->full_name ? ucwords($report->full_name) : 'Anonymous';

    $mailMessage = new MailMessage();

    switch ($report->status) {
      case 'pending':
        return $mailMessage
          ->subject('Animal Abuse Report - Waiting for Review - #' . $report->report_number)
          ->greeting('Hello ' . $displayName . ',')
          ->line('We have received your report and it is currently under review.')
          ->line('**Report Number:** #' . $report->report_number)
          ->line('**Incident Date:** ' . $incidentDate->format('F j, Y'))
          ->line('**Location:** ' . $report->incident_location)
          ->line('**Animal Type:** ' . ucfirst($report->species))
          ->line('**Status:** Pending Review')
          ->line('Our team will review your report and take appropriate action. You will receive another notification once we have processed your report.')
          ->action('View Report Status', url('/transactions/abused-status'))
          ->line('Thank you for helping to protect animals in our community.')
          ->salutation("Regards,\nOrpawnage Team");

      case 'action taken':
        return $mailMessage
          ->subject('Animal Abuse Report - Reviewed and Acknowledged - #' . $report->report_number)
          ->greeting('Hello ' . $displayName . ',')
          ->line('We have reviewed your report and verified its validity.')
          ->line('**Report Number:** #' . $report->report_number)
          ->line('**Status:** Action Taken')
          ->line('**Incident Date:** ' . $incidentDate->format('F j, Y'))
          ->line('Our team has investigated your report and will be taking appropriate action to address the situation.')
          ->line('If you have any additional information or questions regarding this case, please reference the report number above when contacting us.')
          ->action('View Report Details', url('/transactions/abused-status'))
          ->line('Thank you for helping to protect animals in our community.')
          ->salutation("Regards,\nOrpawnage Team");

      case 'rejected':
        return $mailMessage
          ->subject('Animal Abuse Report - Rejected - #' . $report->report_number)
          ->greeting('Hello ' . $displayName . ',')
          ->line('We regret to inform you that we were unable to take action on your report.')
          ->line('**Report Number:** #' . $report->report_number)
          ->line('**Status:** Rejected')
          ->line('**Incident Date:** ' . $incidentDate->format('F j, Y'))
          ->line('**Location:** ' . $report->incident_location)
          ->line('**Reason for Rejecting:** ' . $report->reject_reason)
          ->line('After careful review, we were unable to verify the details of your report or take action at this time.')
          ->line('If you believe this decision was made in error or have additional information to share, please contact us with your report number.')
          ->action('Contact Support', url('/contact'))
          ->line('We appreciate your concern for animal welfare and encourage you to report any future incidents you witness.')
          ->salutation("Regards,\nOrpawnage Team");

      default:
        return $mailMessage
          ->subject('Animal Abuse Report - Status Update - #' . $report->report_number)
          ->greeting('Hello ' . $displayName . ',')
          ->line('Your report status has been updated.')
          ->line('**Report Number:** #' . $report->report_number)
          ->action('View Report Status', url('/transactions/abused-status'))
          ->salutation("Regards,\nOrpawnage Team");
    }
  }
}

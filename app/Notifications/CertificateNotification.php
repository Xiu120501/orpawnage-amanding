<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CertificateNotification extends Notification
{
  use Queueable;

  protected $application;
  protected $certificatePdf;
  protected $vaccinationCardPdf;

  public function __construct($application, $certificatePdf, $vaccinationCardPdf)
  {
    $this->application = $application;
    $this->certificatePdf = $certificatePdf;
    $this->vaccinationCardPdf = $vaccinationCardPdf;
  }

  public function via($notifiable)
  {
    return ['mail'];
  }

  public function toMail($notifiable)
  {
    return (new MailMessage)
      ->subject('Your Pet Adoption Certificates - ' . ucwords($this->application->pet->pet_name))
      ->greeting('Congratulations, ' . $this->application->full_name . '! 🎉')
      ->line('We are delighted to send you the official adoption documents for **' . ucwords($this->application->pet->pet_name) . '**.')
      ->line('Please find attached:')
      ->line('✓ **Adoption Certificate** - Your official adoption document')
      ->line('✓ **Vaccination Card** - Pet health record card')
      ->line('')
      ->line('**Important Information:**')
      ->line('• Keep the adoption certificate in a safe place as proof of ownership')
      ->line('• Present the vaccination card during veterinary visits')
      ->line('• Maintain regular vaccinations and health checkups')
      ->line('• The vaccination card has blank rows for recording future vaccinations')
      ->line('')
      ->line('Thank you for choosing to adopt from Angeles City Veterinary Office. We wish you and ' . ucwords($this->application->pet->pet_name) . ' many happy years together!')
      ->salutation('Best regards, Angeles City Veterinary Office')
      ->attachData(
        $this->certificatePdf,
        'Adoption_Certificate_' . $this->application->transaction_number . '.pdf',
        ['mime' => 'application/pdf']
      )
      ->attachData(
        $this->vaccinationCardPdf,
        'Vaccination_Card_' . ucwords($this->application->pet->pet_name) . '.pdf',
        ['mime' => 'application/pdf']
      );
  }
}

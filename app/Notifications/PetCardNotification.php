<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class PetCardNotification extends Notification
{
  use Queueable;

  protected $application;

  public function __construct($application)
  {
    $this->application = $application;
  }

  public function via($notifiable)
  {
    return ['mail'];
  }

  public function toMail($notifiable)
  {
    $petCardPath = storage_path('app/public/' . $this->application->pet_card_path);
    $petCardContents = file_get_contents($petCardPath);

    return (new MailMessage)
      ->subject('Your Pet Card - ' . ucwords($this->application->transaction_number))
      ->greeting('Congratulations, ' . $this->application->full_name . '!')
      ->line('We are delighted to send you the official pet card')
      ->line('')
      ->line('**Important Information:**')
      ->line('• Keep the pet card in a safe place as proof of ownership')
      ->line('• Present the pet card during veterinary visits')
      ->line('• Maintain regular vaccinations and health checkups')
      ->line('')
      ->line('Thank you for choosing to adopt from Angeles City Veterinary Office. We wish you and ' . ucwords($this->application->pet->pet_name) . ' many happy years together!')
      ->salutation('Best regards, Angeles City Veterinary Office')
      ->attachData(
        $petCardContents,
        'Pet_Card_' . ucwords($this->application->pet->pet_name) . '.pdf',
        ['mime' => 'application/pdf']
      );
  }
}

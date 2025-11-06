<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Pet;

class PetAvailableAgainNotification extends Notification implements ShouldQueue
{
  use Queueable;

  protected $petId;
  protected $petName;

  public function __construct(int $petId, string $petName)
  {
    $this->petId = $petId;
    $this->petName = $petName;
  }

  public function via($notifiable)
  {
    return ['mail'];
  }

  public function toMail($notifiable)
  {
    $pet = Pet::find($this->petId);

    return (new MailMessage)
      ->subject("Pet Available Again - {$this->petName}")
      ->greeting('Hello ' . $notifiable->full_name . ',')
      ->line("Good news! **{$this->petName}** is available for adoption again.")
      ->line('')
      ->line('You previously applied to adopt this pet but another applicant was selected at that time. Unfortunately, that adoption did not proceed.')
      ->line('')
      ->line('**This means you now have another opportunity to apply!**')
      ->line('')
      ->line('**To apply again, please note:**')
      ->line('• You must not have any pending adoption applications')
      ->line('• The pet must still be available (not archived)')
      ->line('• You will need to submit a fresh application')
      ->line('')
      ->action('View ' . $this->petName, url('/services/adopt-a-pet?pet=' . ($pet ? $pet->slug : '')))
      ->line('')
      ->line('**Why are we notifying you?**')
      ->line('We want to give all interested applicants a fair chance. Since you showed genuine interest before, we thought you\'d like to know about this opportunity.')
      ->line('')
      ->line('If you\'re no longer interested or have already adopted another pet, you can safely ignore this email.')
      ->salutation("Thank you,\nOrpawnage Team");
  }
}

<?php

namespace App\Notifications\Experience;

use App\Mails\Experience\NewExperience;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewExperienceNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $experience;


    /**
     * Create a new notification instance.
     *
     * @param $experience
     */
    public function __construct($experience)
    {
        $this->experience = $experience;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array
     */
    public function via(): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return NewExperience
     */
    public function toMail($notifiable): NewExperience
    {
        return (new NewExperience("تم رفع التجربة بنجاح", $notifiable->user, $this->experience))->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            //
        ];
    }
}

<?php

namespace App\Notifications\Experience;

use App\Mails\Experience\UpdateExperience;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class UpdateExperienceNotification extends Notification implements ShouldQueue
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
        return ['mail','whatsapp'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return UpdateExperience
     */
    public function toMail($notifiable): UpdateExperience
    {
        return (new UpdateExperience("تم تعديل التجربة بنجاح", $notifiable->user, $this->experience))->to($notifiable->email);
    }

    public function toWhatsapp(): array
    {
        $ContentSid = '';
        return [
            'ContentSid' => $ContentSid ,
        ];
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

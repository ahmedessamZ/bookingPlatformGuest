<?php

namespace App\Notifications\Experience;

use App\Broadcasting\DatabaseChannel;
use App\Classes\FCM\Data\CustomData;
use App\Classes\FCM\Data\NotificationMessage;
use App\Classes\FCM\Data\NotificationSetting;
use App\Classes\FCM\FcmMessage;
use App\Enum\NotificationType;
use App\Mails\Experience\ExperienceAccepted;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class SendExperienceAcceptedNotifications extends Notification implements ShouldQueue
{
    use Queueable;

    protected $experience;

    public string $action_type;
    public ?string $action_id = null;
    public ?string $notifier_id = null;

    /**
     * Create a new notification instance.
     *
     * @param $experience
     */
    public function __construct($experience)
    {
        $this->experience = $experience;
        $this->action_id = $experience->id;
        $this->action_type = NotificationType::EXPERIENCE_DETAILS->value;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array
     */
    public function via(): array
    {
        return ['mail','sms', 'fcm', DatabaseChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return ExperienceAccepted
     */
    public function toMail($notifiable): ExperienceAccepted
    {
        return (new ExperienceAccepted("تم قبول التجربة", $notifiable->user, $this->experience))->to($notifiable->email);
    }

    public function toSms($notifiable): array
    {
        return [
            'message' => "تم قبول ونشر تجربتك. \n",
            'to' => $notifiable->c_code.$notifiable->phone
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
            "title_en" => $this->getMessage()['title'],
            "title_ar" => $this->getMessage()['title_ar'],
            "body_en" => $this->getMessage()['body'],
            "body_ar" => $this->getMessage()['body_ar'],
        ];
    }

    public function toFcm(object $notifiable) : FcmMessage
    {
        $icon = "/imgs/logo.png";
        $message = new NotificationMessage();
        $message->setTitle($this->getMessage()["title"], 'en');
        $message->setBody($this->getMessage()["body"], 'en');
        $message->setTitle($this->getMessage()["title_ar"], 'ar');
        $message->setBody($this->getMessage()["body_ar"], 'ar');
        $settings = (new NotificationSetting())->setIcon($icon);
        $custom_data = (new CustomData($this->action_id, $this->action_type));
        $fcmMessage = new FcmMessage();
        $fcmMessage->setSettings($settings)->setData($custom_data)->setMessage($message)->priority(FcmMessage::PRIORITY_HIGH);
        return $fcmMessage;
    }

    private function getMessage()
    {
        return [
            'title' => __("Experience approved."),
            'body' => __("Your experience is now live."),
            'title_ar' => __("Experience approved.", [], "ar"),
            'body_ar' => __("Your experience is now live.", [], "ar")
        ];
    }
}

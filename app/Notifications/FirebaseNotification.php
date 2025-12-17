<?php

namespace App\Notifications;

use App\Broadcasting\DatabaseChannel;
use App\Enum\NotificationType;
use App\Classes\FCM\FcmMessage;
use App\Classes\FCM\Data\CustomData;
use App\Classes\FCM\Data\NotificationMessage;
use App\Classes\FCM\Data\NotificationSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class FirebaseNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $data;
    public ?string $notifier_id = null;
    public string $action_type;
    public ?string $action_id = null;

    /**
     * Create a new notification instance.
     *
     * @param $data
     */
    public function __construct($data)
    {
        $this->data = $data;
        $this->notifier_id = null;
        $this->action_id = "push_notification";
        $this->action_type = NotificationType::ADMIN->value;
        $this->afterCommit();
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['fcm', DatabaseChannel::class];
    }

    /**
     * Get the FCM representation of the notification.
     *
     * @param mixed $notifiable
     * @return FcmMessage
     */
    public function toFcm($notifiable): FcmMessage
    {
        $icon = "/imgs/logo.png";

        $message = new NotificationMessage();

        $message->setTitle( $this->getTranslatedMessage('en', 'title'), 'en');
        $message->setBody($this->getTranslatedMessage('en', 'body'), 'en');
        $message->setTitle( $this->getTranslatedMessage('ar', 'title'), 'ar');
        $message->setBody($this->getTranslatedMessage('ar', 'body'), 'ar');

        $settings = (new NotificationSetting())
            ->setIcon($icon);

        $custom_data = (new CustomData($this->action_id, $this->action_type));

        $fcmMessage = new FcmMessage();

        $fcmMessage->setSettings($settings)
            ->setMessage($message)
            ->setData($custom_data)
            ->priority(FcmMessage::PRIORITY_HIGH);

        return $fcmMessage;
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable): array
    {
        return [
            'title_en' => $this->getTranslatedMessage('en', 'title'),
            'title_ar' => $this->getTranslatedMessage('ar', 'title'),
            'body_en' => $this->getTranslatedMessage('en', 'body'),
            'body_ar' => $this->getTranslatedMessage('ar', 'body'),
        ];
    }

    /**
     * Get the translated message for a given locale and type.
     *
     * @param string $locale
     * @param string $type
     * @return string
     */
    private function getTranslatedMessage(string $locale, string $type): string
    {
        $translations = [
            'en' => [
                'title' => $this->data['title_en'] ?? '',
                'body' => $this->data['body_en'] ?? '',
            ],
            'ar' => [
                'title' => $this->data['title_ar'] ?? '',
                'body' => $this->data['body_ar'] ?? '',
            ],
        ];

        return $translations[$locale][$type] ?? '';
    }
}

<?php

namespace App\Notifications\Booking;

use App\Broadcasting\DatabaseChannel;
use App\Enum\NotificationType;
use App\Classes\FCM\FcmMessage;
use App\Classes\FCM\Data\CustomData;
use App\Classes\FCM\Data\NotificationMessage;
use App\Classes\FCM\Data\NotificationSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notification;

class FirebaseHostReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Model $booking;
    public ?string $notifier_id = null;
    public string $action_type;
    public ?string $action_id = null;

    // Define constants for translations
    private const TRANSLATIONS = [
        'en' => [
            'title' => 'Booking reminder',
            'body' => 'Respond within 4 hours to avoid auto-cancellation.',
        ],
        'ar' => [
            'title' => 'تذكير بالحجز',
            'body' => 'الرد خلال 4 ساعات لتجنب الإلغاء التلقائي.',
        ]
    ];

    /**
     * Create a new notification instance.
     *
     * @param $booking
     */
    public function __construct(Model $booking)
    {
        $this->booking = $booking;
        $this->notifier_id = null;
        $this->action_id = $booking->id;
        $this->action_type = NotificationType::BOOKING_DETAILS->value;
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
    public function toFcm(object $notifiable) : FcmMessage
    {
        $icon = "/imgs/logo.png";

        $message = new NotificationMessage();
        // Use constants for message content
        $message->setTitle( $this->getTranslatedMessage('en', 'title'), 'en');
        $message->setBody($this->getTranslatedMessage('en', 'body'), 'en');
        $message->setTitle( $this->getTranslatedMessage('ar', 'title'), 'ar');
        $message->setBody($this->getTranslatedMessage('ar', 'body'), 'ar');

        // Settings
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
    public function toArray($notifiable)
    {
        return [
            'title_en' => $this->getTranslatedMessage('en', 'title'),
            'title_ar' => $this->getTranslatedMessage('ar', 'title'),
            'body_en' => $this->getTranslatedMessage('en', 'body'),
            'body_ar' => $this->getTranslatedMessage('ar', 'body'),
        ];
    }

    private function getTranslatedMessage(string $locale, string $type): string
    {
        return self::TRANSLATIONS[$locale][$type];
    }
}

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
use Illuminate\Http\Request;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class FirebaseGuestBookExperienceNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public string $booking_id;
    public ?string $notifier_id = null;
    public string $action_type;
    public ?string $action_id = null;

    // Define constants for translations
    public const TITLE_EN = "Booking created.";
    public const BODY_EN = "Complete payment to confirm.";
    public const TITLE_AR = "تم إنشاء الحجز.";
    public const BODY_AR = "أكمل الدفع للتأكيد.";

    // Define constants for translations
    public const COMPANY_TITLE_EN = "Booking created.";
    public const COMPANY_BODY_EN = "Host will review and respond.";
    public const COMPANY_TITLE_AR = "تم إنشاء الحجز.";
    public const COMPANY_BODY_AR = "المستضيف سيراجع ويرد.";


    /**
     * Create a new notification instance.
     *
     * @param string $booking_id
     */
    public function __construct(string $booking_id)
    {
        $this->booking_id = $booking_id;
        $this->notifier_id = null;
        $this->action_id = $booking_id;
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
        $message->setTitle($this->toArray($notifiable)["title_en"], 'en');
        $message->setBody($this->toArray($notifiable)["body_en"], 'en');
        $message->setTitle($this->toArray($notifiable)["title_ar"], 'ar');
        $message->setBody($this->toArray($notifiable)["body_ar"], 'ar');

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
            "title_en" => $notifiable->isUser() ? self::TITLE_EN : self::COMPANY_TITLE_EN,
            "title_ar" => $notifiable->isUser() ? self::TITLE_AR : self::COMPANY_TITLE_AR,
            "body_en" => $notifiable->isUser() ? self::BODY_EN : self::COMPANY_BODY_EN,
            "body_ar" => $notifiable->isUser() ? self::BODY_AR : self::COMPANY_BODY_AR,
        ];
    }
}

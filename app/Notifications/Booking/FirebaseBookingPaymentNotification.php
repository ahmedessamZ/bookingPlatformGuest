<?php

namespace App\Notifications\Booking;

use App\Broadcasting\DatabaseChannel;
use App\Enum\NotificationType;
use App\Classes\FCM\FcmMessage;
use App\Classes\FCM\Data\CustomData;
use App\Classes\FCM\Data\NotificationMessage;
use App\Classes\FCM\Data\NotificationSetting;
use App\Enum\UserType;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notification;

class FirebaseBookingPaymentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public  $booking;
    public ?string $notifier_id = null;
    public string $action_type;
    public ?string $action_id = null;

    // Define constants for messages in both languages
    private const TITLE_SUCCESS_EN = "Payment completed.";
    private const BODY_SUCCESS_COMPANY_EN = "Awaiting host response.";
    private const BODY_SUCCESS_PERSONAL_EN = "Awaiting host response.";

    private const TITLE_SUCCESS_AR = "تم الدفع بنجاح.";
    private const BODY_SUCCESS_COMPANY_AR = "بانتظار رد المستضيف.";
    private const BODY_SUCCESS_PERSONAL_AR = "بانتظار رد المستضيف.";


    /**
     * Create a new notification instance.
     *
     * @param Request $request
     */
    public function __construct($booking)
    {
        $this->booking = $booking;
        $this->notifier_id = null;
        $this->action_id =  $booking->id;
        $this->action_type = NotificationType::BOOKING_DETAILS->value;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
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
        // message
        $message->setTitle($this->getMessage()['title'], 'en');
        $message->setBody($this->getMessage()['body'], 'en');
        $message->setTitle($this->getMessage()['title_ar'], 'ar');
        $message->setBody($this->getMessage()['body_ar'], 'ar');

        // settings
        $settings = (new NotificationSetting())
            ->setIcon($icon);

        $custom_data = (new CustomData($this->action_id, $this->action_type));

        $fcmMessage = new FcmMessage();
        $fcmMessage->setSettings($settings)
            ->setMessage($message)
            ->setData($custom_data)
            ->priority(FcmMessage::PRIORITY_HIGH); // Optional - Default is 'normal'.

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
            "title_en" => $this->getMessage()['title'],
            "title_ar" => $this->getMessage()['title_ar'],
            "body_en" => $this->getMessage()['body'],
            "body_ar" => $this->getMessage()['body_ar'],
        ];
    }

    /**
     * Get the translated message based on the user type.
     *
     * @return array
     */
    private function getMessage()
    {
        if ($this->booking->user->type == UserType::COMPANY) {
            return [
                'title' => self::TITLE_SUCCESS_EN,
                'body' => self::BODY_SUCCESS_COMPANY_EN,
                'title_ar' => self::TITLE_SUCCESS_AR,
                'body_ar' => self::BODY_SUCCESS_COMPANY_AR,
            ];
        } else {
            return [
                'title' => self::TITLE_SUCCESS_EN,
                'body' => self::BODY_SUCCESS_PERSONAL_EN,
                'title_ar' => self::TITLE_SUCCESS_AR,
                'body_ar' => self::BODY_SUCCESS_PERSONAL_AR,
            ];
        }
    }
}

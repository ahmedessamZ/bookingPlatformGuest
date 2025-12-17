<?php

namespace App\Classes\FCM;

use App\Classes\FCM\Data\INotificationCustomData;

class Fcm
{

    private $message = [];
    private $custom_data;

    public function __construct()
    {
        //
    }

    /**
     * @return FcmMessage
     */
    public function send(): FcmMessage
    {
        $notification = new FcmMessage();
        $notification->setSettings($this->message)
            ->data($this->custom_data)
            ->priority(FcmMessage::PRIORITY_HIGH);
        return $notification;
    }

    /**
     * @param string      $title
     * @param string      $body
     * @param string      $icon
     * @param string|null $click_action
     * @param string      $sound
     * @return Fcm
     */
    public function prepare(array $message, string $icon = '', string $click_action = null, string $sound = 'default'): Fcm
    {
        $this->message = [
            "icon"         => $icon,
            "click_action" => $click_action,
            'sound'        => $sound
        ];

        return $this;
    }

    public function addCustoms(INotificationCustomData $custom_data): Fcm
    {
        $this->custom_data = $custom_data->getData();

        return $this;
    }

}

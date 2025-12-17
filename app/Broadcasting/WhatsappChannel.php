<?php

namespace App\Broadcasting;

use Illuminate\Notifications\Notification;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class WhatsappChannel
{
    private $from;
    private $messaging_service_sid;

    public function __construct($from, $messaging_service_sid)
    {
        $this->from = $from;
        $this->messaging_service_sid = $messaging_service_sid;
    }
    public function send($notifiable, Notification $notification)
    {
        $data = $notification->toWhatsapp($notifiable);

        $payload = array_merge($data, [
            'From' => $this->from,
            'MessagingServiceSid' => $this->messaging_service_sid,
            'To' => 'whatsapp:+' . $notifiable->c_code . $notifiable->phone,
        ]);

        $this->sendWhatsapp($payload);
    }

    private function sendWhatsapp(array $data)
    {
        try {
            if(env("WHATSAPP_SERVICE_ENABLED") != "true"){
                return;
            }

            $client = new Client();
            $auth = base64_encode(getenv('TWILIO_ACCOUNT_SID') . ':' . getenv('TWILIO_AUTH_TOKEN'));

            if(env("APP_ENV") == "local") return;

            $response = $client->post('https://api.twilio.com/2010-04-01/Accounts/'.getenv('TWILIO_ACCOUNT_SID').'/Messages.json', [
                'headers' => [
                    'Authorization' => 'Basic ' . $auth,
                    'Content-Type' => 'application/json',
                ],
                'form_params' => [
                    'ContentSid' => $data['ContentSid'],
                    'From' => $data['From'],
                    'To' => $data['To'],
                    'MessagingServiceSid' => $data['MessagingServiceSid'],
                    'ContentVariables' => array_key_exists('ContentVariables', $data) && !empty($data['ContentVariables']) ? json_encode($data['ContentVariables'], true) : json_encode(new \stdClass(), true)
                ]
            ]);

            Log::info("WhatsApp Notification sent: " . $response->getBody());

        } catch (\Throwable $th) {
            Log::error("Failed to send WhatsApp Notification: " . $th->getMessage());
        }
    }
}


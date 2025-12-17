<?php

namespace App\Broadcasting;

use GuzzleHttp\Client;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Twilio\Rest\Client as TwilioClient;

class SmsChannel
{
    private $user_name;
    private $password;
    private $sender_name;
    private $url;
    private $client;

    /**
     * SmsChannel constructor.
     * @param $user_name
     * @param $password
     * @param $sender_name
     * @param $url
     */
    public function __construct($user_name, $password, $sender_name, $url)
    {
        $this->user_name = $user_name;
        $this->password = $password;
        $this->sender_name = $sender_name;
        $this->url = $url;
    }

    /**
     * Authenticate the user's access to the channel.
     *
     * @param  $notifiable
     * @param Notification $notification
     * @return void
     */
    public function send($notifiable, Notification $notification)
    {
        $data = $notification->toSms($notifiable);
        $this->sendSms($data['message'], $data['to']);
    }

    private function sendSms(string $message = null, string $to = null)
    {
        $to_country_code = substr($to, 0, 3);

        if(env("SMS_SERVICE_ENABLED") == "true"){
            if ($to_country_code == '966') {
                $this->sendOurSms($message, $to);
            } else {
                $this->sendTwilioSms($message, $to);
            }
        }
    }

    private function sendTwilioSms(string $message, string $to)
    {
        try {
            $account_sid = getenv('TWILIO_ACCOUNT_SID');
            $auth_token = getenv('TWILIO_AUTH_TOKEN');
            $twilio_number = getenv('TWILIO_PHONE_NUMBER');

            if(env("APP_ENV") == "local") return;

            $twilio = new TwilioClient($account_sid, $auth_token);
            $result = $twilio->messages->create('+'.$to, [
                'from' => $twilio_number,
                'body' => $message
            ]);
            Log::info("Twilio SMS Notification: to " . $to . " : " . $message, $result->toArray());
        } catch (\Throwable $th) {
            Log::error("Twilio SMS failed: " . $th->getMessage());
        }
    }

    private function sendOurSms(string $message = null, string $to = null)
    {
        $to = str_replace('966','', $to);
        $data = [
            'src'   => config('services.sms.sendername'),
            'dests'  => [$to],
            'body'  => $message,
        ];

        $url = config('services.sms.url');
        try {

            if(env("APP_ENV") == "local") return ;
            $sms = Http::withHeaders([
                    "Accept"=>'application/json',
                    "Authorization" => "Bearer ".config('services.sms.password')
            ])->post($url,$data);
            Log::info("SMS Notification: to " . $to ." : " . collect($sms->json())->toJson());
        } catch (\Throwable $th) {
            Log::error("SMS Gateway failed: " . $th->getMessage());
        }
    }
}

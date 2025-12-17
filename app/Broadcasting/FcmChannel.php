<?php

namespace App\Broadcasting;

use App\Classes\FCM\FcmMessage;
use App\Models\User;
use Exception;
use Google\Client as GoogleClient;
use GuzzleHttp\Client;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

/**
 * Class FcmChannel.
 */
class FcmChannel
{
    /**
     * @const The API URL for Firebase
     */
    const API_URI = 'https://fcm.googleapis.com/fcm/send';

    /**
     * @var Client
     */
    private $client;

    /**
     * @var string
     */
    private $apiKey;

    /**
     * @param  Client  $client
     */
    public function __construct(Client $client, $apiKey)
    {
        $this->client = $client;
        $this->apiKey = $apiKey;
    }

    /**
     * @param  mixed  $notifiable
     * @param  Notification  $notification
     * @return mixed
     */
    public function send( $notifiable, Notification $notification)
    {
//        if (isset($notifiable->enable_notifications) && !$notifiable->enable_notifications) {
//            return;
//        }

        $fcmMessage = $notification->toFcm($notifiable);

        $response_array = [];

        foreach ($notifiable->notificationTokens as $device) {

                $fcmMessage->to($device->fcm_token);

                $notificationMessage = $fcmMessage->formatData($notifiable->language ?? 'en');
                $message = json_decode($notificationMessage, true);

                Log::info('FCM', ['message' => $message]);

                $newMessage = [
                    "token" => $device->fcm_token,
                    "data" => [
                        "action_id" => $message['data']['action_id'],
                        "action_type" => $message['data']["action_type"]
                    ],
                    "android" => [
                        "notification" => [
                            "click_action" => "FLUTTER_NOTIFICATION_CLICK",
                            "notification_count" => 1,
                            "sound" => "default"
                        ]
                    ],
                    "notification" => [
                        "title" => $message['notification']['title'],
                        "body" => $message['notification']['body'],
                    ],
                    "apns" => [
                        "payload" => [
                            "aps" => [
                                "sound" => "default",
                                "title" => $message['notification']['title'],
                                "body" => $message['notification']['body'],
                            ]
                        ]
                    ]
                ];
                Log::info("FCM Message", $newMessage);
                // .............................. CURL Request ....................................
                $firebaseConfigPath = base_path(env('FIREBASE_CREDENTIALS', 'storage/creds/firebase/firebase-service-account.json'));
                $accessToken = $this->getAccessToken($firebaseConfigPath);
                $projectId = $this->getFirebaseProjectId($firebaseConfigPath);
                Log::info('Access token', ['access token' => $accessToken, "project id" => $projectId]);
                $url = 'https://fcm.googleapis.com/v1/projects/' . $projectId . '/messages:send';
                $headers = [
                    'Authorization: Bearer ' . $accessToken,
                    'Content-Type: application/json',
                ];
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['message' => $newMessage]));
                $response = curl_exec($ch);
                if ($response === false) {
                    throw new \Exception('Curl error: ' . curl_error($ch));
                }
                curl_close($ch);
                $response_array[] = [
                    'res' => json_decode($response, true),
                ];
                Log::info('FCM Message Response', ['response' => $response_array]);
                // .............................. CURL Request ....................................
            }

        return $response_array;
    }

    function getAccessToken($serviceAccountPath) {
        $client = new GoogleClient();
        $client->setAuthConfig($serviceAccountPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->useApplicationDefaultCredentials();
        $token = $client->fetchAccessTokenWithAssertion();
        return $token['access_token'];
    }

    function getFirebaseProjectId($filePath): string
    {
        // Check if the file exists
        if (!file_exists($filePath)) {
            throw new Exception('Firebase configuration file not found.');
        }
        // Decode the JSON file
        $config = json_decode(file_get_contents($filePath), true);
        // Retrieve the project_id
        if (isset($config['project_id'])) {
            return $config['project_id'];
        }
        throw new Exception('Project ID not found in Firebase configuration.');
    }
}

<?php

namespace App\Http\Resources\Api\V1\Guest\Notification;

use App\Http\Resources\Api\V1\Guest\User\UserBasicInfoResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetMyNotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            "id"          => $this->id,
            "action_type" => $this->action_type,
            "action_id"   => $this->action_id,
            "data"        => $this->getNotificationData($request),
            "user"        => new UserBasicInfoResource($this->notifier),
            "is_read"     => !is_null($this->read_at),
            'created_at'  => $this->created_at
        ];
    }

    private function getNotificationData(Request $request)
    {
        $data = $this->data;
        return [
            'title' => $request->header('Accept-Language') == 'ar' ? $data->title_ar : $data->title_en,
            'body' => $request->header('Accept-Language') == 'ar' ? $data->body_ar : $data->body_en,
        ];
    }
}

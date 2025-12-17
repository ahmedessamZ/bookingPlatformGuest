<?php

namespace App\Http\Resources\Api\V1\Host\Notification;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource collection into an array.
     *
     * @param null $request
     * @return array
     */
    public function toArray($request = null): array
    {
        $data =  [
            'id' => $this->id,
            'date' => Carbon::parse($this->created_at)->diffForHumans(),
            'title' => $this->getTitle(),
            'description' => $this->getDescription(),
            'is_seen' => (bool)$this->read_at,
            "action" => [
                'id' => $this->action_id,
                'type' => $this->action_type,
            ],
        ];


        return $data;
    }

    private function getTitle()
    {
        return app()->getLocale() == 'ar' ? $this->data->title_ar : $this->data->title_en;
    }

    private function getDescription()
    {
        return app()->getLocale() == 'ar' ? ($this->data->description_ar ?? $this->data->body_ar) : ($this->data->description_en ?? $this->data->body_en);
    }

}


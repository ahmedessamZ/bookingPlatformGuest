<?php

namespace App\Http\Resources\Api\V1\Guest\Notification;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class GetMyNotificationCollection extends ResourceCollection
{
    /**
    * json parser
    */
     public $collects = GetMyNotificationResource::class;

    public $isPaginated = true;

    public $dataHolder = 'notifications';

    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return parent::toArray($request);
    }
}

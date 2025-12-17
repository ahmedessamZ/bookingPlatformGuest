<?php

namespace App\Http\Resources\Api\V1\Host\Notification;

use App\Traits\HasPagination;
use Illuminate\Http\Resources\Json\ResourceCollection;

class NotificationCollection extends ResourceCollection
{
    use HasPagination;

    private bool $paginated;

    private  $data;

    /**
     * Create a new resource instance.
     *
     * @param $data
     * @param bool $pagination
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    final public function toArray($request = null)
    {
        $data = [
            'notifications' => NotificationResource::collection($this->data),
            'pagination'    => $this->getPaginationData($this->data)
        ];

        return $data;
    }
}

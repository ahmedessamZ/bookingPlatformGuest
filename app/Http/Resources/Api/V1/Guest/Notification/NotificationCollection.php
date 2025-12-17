<?php

namespace App\Http\Resources\Api\V1\Guest\Notification;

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
    public function __construct($data, bool $pagination = false)
    {
        $this->data = $data;
        $this->paginated = $pagination;
    }

    final public function toArray($request = null)
    {

        $data = [
            'notifications' => NotificationResource::collection($this->data),
        ];

        if ($this->paginated) {
            $data['pagination'] = $this->getPaginationData($this->data);
        }

        return $data;
    }
}

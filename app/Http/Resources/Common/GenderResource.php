<?php

namespace App\Http\Resources\Common;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GenderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        if ($this->resource == '1') {
            return [
                'id' => '1',
                'name' => __('Male')
            ];
        }
        return [
            'id' => '2',
            'name' => __('Female')
        ];
    }
}

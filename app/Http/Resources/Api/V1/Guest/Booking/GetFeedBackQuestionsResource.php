<?php

namespace App\Http\Resources\Api\V1\Guest\Booking;


use App\Http\Resources\Api\V1\Booking\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetFeedBackQuestionsResource extends JsonResource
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
            'id'=> $this->id,
            'question'=> getLocalizedKey($this, 'question'),
            'type'=> $this->type,
            'options'=> count($this->options) ? collect($this->options)->map(function ($option){
                return getLocalizedKey($option, "option");
            }) : [],
        ];
    }

}

<?php

namespace App\Http\Resources\Api\V1\Host\Experience;

use App\Enum\DaysEnum;
use App\Enum\Months;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StayResource extends JsonResource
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
            'max_guest' => $this->full_day_max_guests,
            'min_guest' => $this->full_day_min_guests,
            'price_per_day_before' => $this->full_day_price,
            'price_per_day_after' => $this->full_day_price_after,
            'has_special_price' => $this->full_day_allow_special_price,
            'special_price_before' => $this->full_day_special_price,
            'special_price_after' => $this->full_day_special_price_after,
            'check_in_out' => GetExperienceTimesResource::collection($this->times()->isStay()->get()),
            'special_days' => $this->day_use_days_selected ? json_decode($this->full_day_days_selected, true) : [],
            'permit_number' => $this->permitNumber,
            'id_number' => $this->idNumber,
        ];
    }
}

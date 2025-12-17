<?php

namespace App\Http\Resources\Api\V1\Host\Experience;

use App\Enum\DaysEnum;
use App\Enum\Months;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExperienceResource extends JsonResource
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
            'max_guest' => $this->max_guests,
            'min_guest' => $this->min_guests,
            'price_per_day_before' => $this->price,
            'price_per_day_after' => $this->price_after,
            'has_special_price' => $this->day_use_allow_special_price,
            'special_price_before' => $this->day_use_special_price,
            'special_price_after' => $this->day_use_special_price_after,
            'check_in_out' => GetExperienceTimesResource::collection(($this->times()->isExperience()->get())),
            'check_in_out_label' => GetExperienceTimesLabelResource::collection(($this->times()->isExperience()->get())),
            'is_group_booking_enabled' => $this->is_group_booking_enabled,
            'special_days' => $this->day_use_days_selected ? json_decode($this->day_use_days_selected, true) : [],
        ];
    }
}

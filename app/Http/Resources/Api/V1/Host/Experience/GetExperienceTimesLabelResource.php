<?php

namespace App\Http\Resources\Api\V1\Host\Experience;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetExperienceTimesLabelResource extends JsonResource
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
            'check_in' => Carbon::parse($this->check_in)->format('g:i A'),
            'check_out' => Carbon::parse($this->check_out)->format('g:i A'),
        ];
    }
}


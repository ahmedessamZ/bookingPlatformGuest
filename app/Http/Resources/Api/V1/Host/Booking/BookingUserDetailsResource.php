<?php

namespace App\Http\Resources\Api\V1\Host\Booking;

use App\Http\Resources\Common\CountryResource;
use App\Http\Resources\Common\GenderResource;
use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingUserDetailsResource extends JsonResource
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
            'id' => $this->id,
            'name' => $this->first_name . " " .$this->last_name,
            'description' => getLocalizedKey($this, 'about_you'),
            'image' => new MediaResource($this->getProfilePictureAttribute()),
            'phone' => "$this->c_code-$this->phone",
            'gender' => new GenderResource($this->gender),
            'country' => getLocalizedKey($this->country, 'name'),
        ];
    }}

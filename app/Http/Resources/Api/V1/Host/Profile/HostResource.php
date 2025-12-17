<?php

namespace App\Http\Resources\Api\V1\Host\Profile;

use App\Http\Resources\Common\CityResource;
use App\Http\Resources\Common\GenderResource;
use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        $data = [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'phone' => "$this->c_code-$this->phone",
            'email' => $this->email,
            'image' => $this->getProfilePictureHostAttribute() ? new MediaResource($this->getProfilePictureHostAttribute()) : null,
            'gender' => new GenderResource($this->gender),
            'city' => $this->city ? new CityResource($this->city) : null,
            'notifications_count' => $this->notifications()->unread()->count(),
            'about' => getLocalizedKey($this, 'about_you'),
            'about_ar' => $this->about_you_ar,
            'about_en' => $this->about_you,
            'email_verified' => $this->email_verified_at ? true : false,
            'phone_verified' => $this->phone_verified_at ? true : false,
            'user_type' => $this->type,
            'enable_notifications' => $this->enable_notifications,
            "bank_info" => new BankInformationResource($this->bankInformation),
            "english_level" => optional($this->hostLanguage)->proficiency_level
        ];

        if ((isset($this->additional['access_token'])) && $this->userIsCompleteProfile()) {
            $data["access_token"] = $this->getAccessToken();
        }

        return $data;
    }

    private function getAccessToken(): string
    {
        $parts = explode('|', $this->createToken($this->id)->plainTextToken);

        return $parts[1] ?? '';
    }


}

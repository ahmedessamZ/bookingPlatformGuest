<?php

namespace App\Http\Resources\Api\V1\Guest\User;

use App\Enum\UserMediaType;
use App\Http\Resources\Common\CountryResource;
use App\Http\Resources\Common\GenderResource;
use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserIfPhoneNotVerifiedResource extends JsonResource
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
            'image' => $this->hasMedia(UserMediaType::PROFILE_PICTURE->value) ? new MediaResource($this->getProfilePictureAttribute()) : null,
            'gender' => new  GenderResource($this->gender),
            'country' => $this->country ? new CountryResource($this->country) : null,
            'notifications_count' => 0,
            'about' => getLocalizedKey($this, 'about_you'),
            'email_verified' => $this->email_verified_at ? true : false,
            'phone_verified' => $this->phone_verified_at ? true : false,
            'user_type' => $this->type,
            'enable_notifications' => $this->enable_notifications,
            'social_type'           => $this->social_type,
            'social_id'             => $this->social_id,
            'completed_profile'     => $this->userIsCompleteProfile(),
            "verification_token"    => $this->additional["verification_token"] ?? null
        ];

        return $data;
    }

    private function getAccessToken(): string
    {
        $parts = explode('|', $this->createToken($this->id)->plainTextToken);

        return $parts[1] ?? '';
    }


}

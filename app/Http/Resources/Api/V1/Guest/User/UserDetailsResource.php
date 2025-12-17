<?php

namespace App\Http\Resources\Api\V1\Guest\User;

use Illuminate\Http\Resources\Json\JsonResource;

class UserDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            "id" => $this->id,
            "first_name" => $this->first_name,
            "last_name" => $this->last_name,
            "phone" => $this->phone,
            "email" => $this->email,
            "social_type" => $this->social_type,
            "social_id" => $this->social_id,
            "type" => $this->type,
            "has_password" => $this->has_password,
            "activation_status" => $this->activation_status,
            "access_token" => $this->when(!is_null($this->access_token), function() {
                return $this->access_token->accessToken;
            }),
            "profile" => $this->picture,
            'c_code'=> $this->c_code
        ];
    }
}

<?php

namespace App\Http\Resources\Api\V1\Host\Profile;

use App\Http\Resources\Common\CityResource;
use App\Http\Resources\Common\GenderResource;
use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BankInformationResource extends JsonResource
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
            'holder_name'    => $this->holder_name ?? null,
            'bank_name'      => $this->bank_name ?? null,
            'account_number' => $this->account_number ?? null,
            'iban'           => $this->iban ?? null,
        ];
    }
}

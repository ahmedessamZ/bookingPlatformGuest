<?php

namespace App\Http\Resources\Api\V1\Host\Experience;

use App\Enum\CurrencyType;
use App\Enum\ExperienceType;
use App\Http\Resources\Api\V1\Guest\Experience\ExperienceHelperTrait;
use App\Http\Resources\Api\V1\Guest\Experience\GetExperienceGalleryResource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class GetExperienceResource extends JsonResource
{
    use ExperienceHelperTrait;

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
            'title' => getLocalizedKey($this, "title"),
            "date" => Carbon::parse($this->created_at)->format("d M Y, D"),
            "city" => getLocalizedKey($this->city, "name"),
            "type" => ExperienceType::getType($this->is_full_day_enabled, $this->is_day_use_enabled),
            "status" => $this->status,
            'image' => new GetExperienceGalleryResource($this->getIsFeaturedImage()),
        ];

        return $data;
    }
}

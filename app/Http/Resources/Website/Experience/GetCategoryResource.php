<?php

namespace App\Http\Resources\Website\Experience;

use App\Enum\CategoryMediaTypes;
use App\Http\Resources\Common\CategoryMediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetCategoryResource extends JsonResource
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
            'name' => getLocalizedKey($this, "title"),
            'image' => new CategoryMediaResource($this->getFirstMedia(CategoryMediaTypes::CATEGORY_IMAGE->value)),
            'experiences_count' => $this->experiences()->count(),
            'experiences' => GetExperienceResource::collection($this->experiences->take(6)),
        ];
    }
}

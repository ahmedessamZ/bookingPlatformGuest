<?php

namespace App\Http\Resources\Api\V1\Host\Experience;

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
            'name_en' => $this->title_en,
            'name_ar' => $this->title_ar,
            'image' => new CategoryMediaResource($this->getFirstMedia(CategoryMediaTypes::CATEGORY_IMAGE->value)),
        ];
    }
}


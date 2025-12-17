<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use App\Enum\CurrencyType;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class GetSuggestedExperiencesResource extends JsonResource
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
        return [
            'id' => $this->id,
            'title' => getLocalizedKey($this, "title"),
            'image' => new GetExperienceGalleryResource(
                $this->getIsFeaturedImage()
            ),
            'price' => getPriceByCurrency($this->starting_price, Str::upper($request->header('Accept-Currency'))),
            'price_unit' => $this->getPriceUnit(),
            "rate" => (string) number_format($this->rate,1),
            "currency" => [
                'name'=>CurrencyType::getCurrencyTranslation($request->header('Accept-Currency'), $request->header('Accept-Language'))
            ],
            "reviews_count" => $this->reviews()->active()->count(),
            "city" => getLocalizedKey($this->city, "name"),
        ];
    }
}

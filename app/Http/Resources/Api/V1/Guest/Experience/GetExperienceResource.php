<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use App\Enum\CurrencyType;
use App\Enum\ExperienceType;
use App\Models\Media;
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
            'description' => getLocalizedKey($this, "description"),
            'images_count' => $this->images()->count(),
            'price' => getPriceByCurrency($this->starting_price, Str::upper($request->header('Accept-Currency'))),
            'price_unit' => $this->getPriceUnit(),
            "rate" => number_format($this->rate,1),
            "reviews_count" => $this->reviews()->active()->count(),
            "is_favorite" =>   (bool) $this->favourites_count,
            "city" => getLocalizedKey($this->city, "name"),
            "currency" => [
                'name'=>CurrencyType::getCurrencyTranslation($request->header('Accept-Currency'), $request->header('Accept-Language'))
            ],
            'image' => new GetExperienceGalleryResource(
                $this->getIsFeaturedImage()
            ),
            "type" => ExperienceType::getType($this->is_full_day_enabled, $this->is_day_use_enabled),


        ];

        return $data;
    }
}

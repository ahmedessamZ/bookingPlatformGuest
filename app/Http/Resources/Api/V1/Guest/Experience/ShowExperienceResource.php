<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use App\Enum\BookingStatus;
use App\Enum\Categories;
use App\Enum\CurrencyType;
use App\Enum\DoorType;
use App\Enum\ExperienceType;
use App\Enum\HostLanguage;
use App\Http\Resources\Api\V1\Guest\Faq\RefundPolicyResource;
use App\Models\Media;
use App\Services\SEO\GetSeoPageService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Mockery\Exception;

class ShowExperienceResource extends JsonResource
{
    use ExperienceHelperTrait;

    private $request;
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        $this->request = $request;

        $type = (int)($this->request->type ?? $this->getType());
        return [
            'id' => $this->id,
            'title' => getLocalizedKey($this, "title"),
            'description' => $type == ExperienceType::STAY->value ? getLocalizedKey($this, "description_stay") : getLocalizedKey($this, "description"),
            'description_summary' => $type == ExperienceType::STAY->value ? Str::limit(strip_tags(getLocalizedKey($this, "description_stay")),50,'') : Str::limit(strip_tags(getLocalizedKey($this, "description")), 50, ''),
            'images_count' => $this->images()->count(),
            'price' => getPriceByCurrency($this->starting_price, Str::upper($request->header('Accept-Currency'))),
            'price_unit' => $this->getPriceUnit(),
            'type' => $this->getType(),
            "rate" => (string) number_format($this->rate,1),
            "time" => Carbon::parse(optional($this->times->first())->check_in)->format('h:i A') . " - " . Carbon::parse(optional($this->times->first())->check_out)->format('h:i A'),
            "reviews_count" => $this->reviews()->active()->count(),
            "reviews" =>  ExperienceReviewsResource::collection( $this->reviews),
            "is_favorite" =>  (bool) $this->favourites_count,
            "city" => getLocalizedKey($this->city, "name"),
            "english_level" => HostLanguage::getHostLanguageLevel(optional(optional($this->user)->hostLanguage)->proficiency_level),
            "extra_info" => [
                "committed_to_safety" => true,
                "number_of_persons" => __('up_to_people', ['count' => $this->getMaxNumberOfPersons()]) ,
                "unit_type" => $this->getUnitType(),
                "view_type" => $this->getDoorType(),
            ],
            "guests_count" => [
                'stay'=>[
                    "min_guests" => $this->full_day_min_guests,
                    "max_guests" => $this->full_day_max_guests,
                ],
                'experience'=>[
                    "min_guests" => $this->min_guests,
                    "max_guests" => $this->max_guests,
                ]
            ],

            "see_the_menu" => getLocalizedKey($this, "food_menu"),
            "refund_policy" => $this->getRefundPage(),
            "special_requests" => getLocalizedKey($this, "special_requests"),
            "currency" => [
                'name'=>CurrencyType::getCurrencyTranslation($request->header('Accept-Currency'), $request->header('Accept-Language'))
            ],
            'image' => new GetExperienceGalleryResource(
                $this->getIsFeaturedImage()
            ),
            "location" => [
                "lat" => (float)$this->lat,
                "lng" => (float)$this->long,
                "address" => $this->getAddress()
            ],
            "extra_services" => ExperienceExtraServicesResource::collection($this->amenities),
            "about_host" => new GetHostUserDetailsResource($this->user),
            "gallery" =>   GetExperienceGalleryResource::collection(
                $this->getMedia('experiences_galleries')
                    ->sortByDesc(fn($media) => $media->getCustomProperty('is_featured', false)) // Sort by is_featured
                    ->sortBy(fn($media) => $media->getCustomProperty('is_video', false)))

        ];
    }
    private function getType()
    {

        return ExperienceType::getType($this->is_full_day_enabled, $this->is_day_use_enabled);
    }

    private function getMaxNumberOfPersons()
    {

        if ($this->getType() == ExperienceType::STAY->value) {
            return $this->full_day_max_guests;
        }


        if ($this->getType() == ExperienceType::EXPERIENCE->value) {
            return $this->max_guests;
        }

        if ($this->getType() == ExperienceType::EXPERIENCE_AND_STAY->value) {
            return $this->full_day_max_guests;
        }
    }


    private function getUnitType()
    {
        return request()->header('Accept-Language') == 'en' ? Categories::from($this->category)->details()['en']['title'] : Categories::from($this->category)->details()['ar']['title'];
    }

    private function getDoorType()
    {
        $guest_space_titles = explode(',', $this->guest_space_title);

        $data = '';
        foreach ($guest_space_titles as $key => $guest_space_title) {
            $data .= DoorType::getDetails($guest_space_title, request()->header('Accept-Language'))['title'];

            if ($key === 0 && count($guest_space_titles) > 1) {
                $data .= ' & ';
            }

        }
        return $data;
    }

    private function getAddress()
    {
        $address = "";
        if (auth()->check() && in_array($this->id, auth()->user()->bookings()->whereIn('status', [BookingStatus::PENDING->value,BookingStatus::ACCEPTED->value, BookingStatus::PAID->value, BookingStatus::COMPLETED->value])->pluck('experience_id')->toArray())) {
            $address = $this->full_address;
        } else {


            try {
                if (!empty( $this->map_response['results'])) {
                    $addressComponents = $this->map_response['results'][0]['address_components'];

                    foreach ($addressComponents as $component) {
                        if (in_array('country', $component['types'])) {
                            $address.= $component['long_name'];
                        }

                        if (in_array('locality', $component['types'])) {
                            $address.=" ";
                            $address.= $component['long_name'];
                        }
                        if (in_array('administrative_area_level_1', $component['types'])) {
                            $address.=" ";
                            $address.= $component['long_name'];
                        }

                    }


                }
            }catch (Exception $exception){
                Log::error('get Address Exception . ' . $exception->getMessage(), $exception->getTrace());
                return $address;
            }


        }


        return $address;
    }

    private function getMimeType($url)
    {
        // Send a HEAD request to get headers only
        $response = Http::head($url);

        // Get the MIME type from the Content-Type header
       return $response->header('Content-Type');
    }

    private function getRefundPage()
    {
        return new RefundPolicyResource(app(GetSeoPageService::class)->getRefundPage());
    }
}

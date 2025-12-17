<?php

namespace App\Http\Resources\Website\Experience;

use Carbon\Carbon;
use App\Enum\CurrencyType;
use Illuminate\Support\Str;
use App\Enum\ExperienceType;
use Illuminate\Http\Request;
use App\Enum\ExperienceMediaType;
use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Resources\Json\JsonResource;

class GetExperienceDetailsResource extends JsonResource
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
            'unique_id' => $this->unique_id,
            'slug' => $this->slug_en,
            'url' => $this->webUrl(),
            'title' => getLocalizedKey($this, 'title'),
            'description' => getLocalizedKey($this, 'description'),
            'description_stay' => getLocalizedKey($this, 'description_stay'),
            'images_count' => $this->images()->count(),
            'price' => round(getPriceByCurrency((float)$this->starting_price, Str::upper($request->header('Accept-Currency'))), 2),
            'experience_price' => round(getPriceByCurrency((float)$this->price_after, Str::upper($request->header('Accept-Currency'))), 2),
            'stay_price' => round(getPriceByCurrency((float)$this->full_day_price_after, Str::upper($request->header('Accept-Currency'))), 2),
            'day_use_allow_special_price' => $this->day_use_allow_special_price,
            'day_use_special_price_after' => round(getPriceByCurrency((float)$this->day_use_special_price_after, Str::upper($request->header('Accept-Currency'))), 2),
            'day_use_days_selected' => json_decode($this->day_use_days_selected) ?? [],
            'full_day_allow_special_price' => $this->full_day_allow_special_price,
            'full_day_special_price_after' => round(getPriceByCurrency((float)$this->full_day_special_price_after, Str::upper($request->header('Accept-Currency'))), 2),
            'full_day_days_selected' => json_decode($this->full_day_days_selected) ?? [],
            'price_unit' => $this->getPriceUnit(),
            'rate' => number_format($this->rate, 1),
            'reviews_count' => $this->reviews()->active()->count(),
            'is_favorite' => (bool) $this->favourites_count,
            'city' => getLocalizedKey($this->city, 'name'),
            'currency' => [
                'name' => CurrencyType::getCurrencyTranslation($request->header('Accept-Currency'), $request->header('Accept-Language'))
            ],
            'image' => new GetExperienceGalleryResource($this->getIsFeaturedImage()),
            'images' => GetExperienceGalleryResource::collection($this->getMedia(ExperienceMediaType::EXPERIENCE_GALLERIES->value)),
            'type' => ExperienceType::getType($this->is_full_day_enabled, $this->is_day_use_enabled),
            'type_print' => ExperienceType::from(ExperienceType::getType($this->is_full_day_enabled, $this->is_day_use_enabled))->getLabel(),
            'special_requests' => getLocalizedKey($this, 'special_requests'),
            'guests_count' => [
                'stay' => [
                    'min_guests' => $this->full_day_min_guests,
                    'max_guests' => $this->full_day_max_guests,
                ],
                'experience' => [
                    'min_guests' => $this->min_guests,
                    'max_guests' => $this->max_guests,
                ]
            ],
            'times' => [
                'stay' => $this->times()
                    ->isStay()
                    ->get()
                    ->map(fn($time) => [
                        'original_check_in' => Carbon::parse($time->check_in)->format('g:i A'),
                        'check_in' => $this->formatTime($time->check_in),
                        'original_check_out' => Carbon::parse($time->check_out)->format('g:i A'),
                        'check_out' => $this->formatTime($time->check_out)
                    ]),
                'experience' => $this->times()
                    ->isExperience()
                    ->get()
                    ->map(fn($time) => [
                        'original_check_in' => Carbon::parse($time->check_in)->format('g:i A'),
                        'check_in' => $this->formatTime($time->check_in),
                        'original_check_out' => Carbon::parse($time->check_out)->format('g:i A'),
                        'check_out' => $this->formatTime($time->check_out)
                    ])
            ],
            'have_food_menu' => $this->have_food_menu,
            'food_menu' => getLocalizedKey($this, 'food_menu'),
            'host' => [
                'id' => $this->user->id,
                'name' => $this->user->first_name . ' ' . $this->user->last_name,
                'description' => getLocalizedKey($this->user, 'about_you'),
                'image' => new MediaResource($this->user->getProfilePictureAttribute()),
                'language' => $this->getHostLanguages(),
            ],
            'lat' => $this->lat,
            'long' => $this->long,
            'category' => $this->category,
            'amenities' => $this->amenities->map(function($amenity) use ($request) {
                return [
                    'id' => $amenity->id,
                    'name' => getLocalizedKey($amenity, 'name'),
                    'available_quantity' => $amenity->available_quantity,
                    'price' => round(getPriceByCurrency((float)$amenity->price, Str::upper($request->header('Accept-Currency'))), 2),
                    'price_after' => round(getPriceByCurrency((float)$amenity->price_after, Str::upper($request->header('Accept-Currency'))), 2),
                ];
            }),
            'rules' => [
                'which_days' => $this->which_days,
                'which_months' => $this->which_months,
                'all_days' => $this->all_days,
                'all_months' => $this->all_months,
            ],
        ];
        return $data;
    }

    private function getPriceUnit()
    {
        if (Request()->type == ExperienceType::EXPERIENCE->value) {
            return __('per person');
        }
        return __('per night');
    }

    private function formatTime($time)
    {
        $carbonTime = Carbon::parse($time);
        if (app()->getLocale() === 'ar') {
            $format = $carbonTime->format('h:i');
            $period = $carbonTime->format('A') === 'AM' ? 'ص' : 'م';
            return $format . ' ' . $period;
        }
        return $carbonTime->format('h:i A');
    }

    private function getHostLanguages()
    {
        $languages = [];
        foreach ($this->user->hostLanguages as $language) {
            $languages[] = [
                'id' => $language->id,
                'language_name' => getLocalizedKey($language, 'language_name'),
                'proficiency_level' => $language->proficiency_level,
            ];
        }
        return $languages;
    }
}

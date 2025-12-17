<?php

namespace App\Http\Resources\Api\V1\Host\Experience;

use App\Enum\Categories;
use App\Enum\DaysEnum;
use App\Enum\DoorType;
use App\Enum\ExperienceType;
use App\Enum\HostLanguage;
use App\Enum\Months;
use App\Http\Resources\Api\V1\Guest\Experience\GetExperienceGalleryResource;
use App\Http\Resources\Api\V1\Host\Reviews\HostReviewsResource;
use App\Models\DynamicCommission;
use Carbon\Carbon;
use Illuminate\Http\Request;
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
        return [
            'id' => $this->id,
            'title' => getLocalizedKey($this, 'title'),
            'title_en' => $this->title_en,
            'title_ar' => $this->title_ar,
            'description' => getLocalizedKey($this, 'description'),
            'description_en' => $this->description_en,
            'description_ar' => $this->description_ar,
            'images_count' => $this->getMedia('experiences_galleries')->count(),
            'type' => $this->getExperienceType(),
            'rate' => round($this->rate,1),
            'time' => $this->times->map(function ($time) {
                return Carbon::parse($time->check_in)->format('h:i A') . " - " . Carbon::parse($time->check_out)->format('h:i A');
            }),
            'all_days' => (bool)$this->all_days,
            'days' => $this->all_days ? [] : ($this->which_days ? explode(',', $this->which_days) : []),
            'all_months' => (bool)$this->all_months,
            'months' => $this->all_months ? [] : array_map(fn($month) => Months::fromShortName($month), $this->which_months ? explode(",", $this->which_months) : []),
            'city' => new GetCityResource($this->city),
            'categories' => GetCategoryResource::collection($this->categories),
            'reviews_count' => $this->reviews()->active()->count(),
            'status' => $this->status,
            'english_level' => HostLanguage::getHostLanguageLevel(optional(optional($this->user)->hostLanguage)->proficiency_level),
            'unit_type' => $this->getUnitType(),
            'unit_type_label' => $this->getUnitTypeLabel(),
            'view_type' => $this->getDoorType(),
            'view_type_label' => $this->getDoorTypeLabel(),
            'is_stay_enabled' => (bool)$this->is_full_day_enabled,
            'stay' => $this->is_full_day_enabled ? new StayResource($this) : null,
            'is_experience_enabled' => (bool)$this->is_day_use_enabled,
            'experience' => $this->is_day_use_enabled ? new ExperienceResource($this) : null,
            'offer_food' => (bool)$this->have_food_menu,
            'menu' => getLocalizedKey($this, 'food_menu'),
            'menu_en' => $this->food_menu_en,
            'menu_ar' => $this->food_menu_ar,
            'special_requests' => getLocalizedKey($this, 'special_requests'),
            'special_requests_en' => $this->special_requests,
            'special_requests_ar' => $this->special_requests_ar,
            'gallery' => GetExperienceGalleryResource::collection($this->getMedia('experiences_galleries')),
            'location' => [
                'lat' => $this->lat,
                'lng' => $this->long,
                'address' => $this->full_address
            ],
            'extra_services' => ExtraServicesResource::collection($this->amenities),
            'specific_dates' => $this->specificDates->map(function ($date) {
                return (string)$date->specific_date;
            })->toArray(),
            'reviews' => HostReviewsResource::collection($this->reviews()->active()->get()),
            'next_step' =>$this->current_step ? ++$this->current_step : null,
            'Booking_commission' => $this->custom_commission_rate ?? (float) DynamicCommission::first()->value ?? 0,
        ];
    }

    private function getExperienceType()
    {
        return ExperienceType::getType($this->is_full_day_enabled, $this->is_day_use_enabled);
    }

    private function getUnitType()
    {
        return $this->category;
    }

    private function getUnitTypeLabel()
    {
        return Categories::from($this->category)->details()[app()->getLocale()]['title'];
    }

    private function getDoorTypeLabel()
    {
        $guest_space_titles = explode(',', $this->guest_space_title);
        $data = [];
        foreach ($guest_space_titles as $guest_space_title) {
            $data[] = DoorType::getDetails($guest_space_title, app()->getLocale())['title'];
        }
        return array_unique($data);
    }
    private function getDoorType()
    {
        return array_unique(explode(',', $this->guest_space_title));
    }
}

<?php


namespace App\Repositories;

use App\DTOs\Common\AbstractDTO;
use App\DTOs\Host\Experience\StepFour\UpdateStepFourDTO;
use App\DTOs\Host\Experience\StepTwo\UpdateStepTwoDTO;
use App\DTOs\User\Experience\UpdateExperienceFavouriteDTO;
use App\Enum\ActivationType;
use App\Enum\ExperienceType;
use App\Filters\Filters;
use App\Models\Booking;
use App\Models\Experience;
use App\Models\Rate;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Enum\ConfigurationType;

class ExperienceRepository extends Repository implements ExperienceRepositoryInterface
{
    private $selected;

    public function __construct(Experience $model)
    {
        parent::__construct($model);
        $locale = app()->getLocale();
        $slugLocale = $locale === 'zh' ? 'en' : $locale;

        $this->selected = [
            '*',
            "title_{$locale} as title",
            "slug_{$slugLocale} as slug",
            "description_{$locale} as description"
        ];
    }

    /**
     * show the record with the given unique_id
     * @param int $unique_id
     */
    public function findByUniqueIdWithRate($unique_id)
    {
        return $this->model->where('unique_id', $unique_id)->whereHas("user")->select("*")->rate()->firstOrFail();
    }

    public function findWithRate($id)
    {
        return $this->model->whereHas("user")->select("*")->whereHas("user")->rate()->findOrFail($id);
    }

    /**
     * @param int $app_type
     * @return mixed
     */
    public function allExperienceData()
    {
        $Experience = $this->model
            ->select($this->selected)
            ->active()
            ->get();

        return $Experience;
    }

    public function bookingRequests()
    {
        $user_id = auth('user')->user()->id;

        $bookings = Booking::select('bookings.*')->join('experiences', function ($join) use ($user_id) {
            $join->on('experiences.id', '=', 'bookings.experience_id')
                ->where('experiences.user_id', $user_id);
        })->where('bookings.status', '!=', 'new')->with('experience')->latest()->get();


        return $bookings;
    }


    public function getBookings()
    {
        $bookings = auth('user')->user()->bookings()->with('dates')->with(['experience' => function ($query) {
            return $query->select($this->selected)->get();
        }])->whereHas('experience', function ($query) {
            $query->where('deleted_at', null);
        })->orderBy('created_at', "DESC")->get();
        return $bookings;
    }

    public function showExperience($id)
    {

        $experience = $this->model
            // ->where('status',ActivationType::ACTIVE)
            ->select($this->selected)
            ->where('id', $id)->first();
        $experience->increment('views');


        return $experience;
    }

    public function showExperienceBySlug($slug)
    {
        $model = $this->model->select($this->selected)->where('slug_en', $slug)->orWhere('slug_ar', $slug)->active()->firstOrFail();
        $model->increment('views');
        return $model;
    }

    public function showExperienceByUnique_id($unique_id)
    {
        $model = $this->model->select($this->selected)->where('unique_id', $unique_id)->active()->first();
        if ($model) {
            $model->increment('views');
        }
        return $model;
    }


    public function similarExperiences($id, $limit = 4)
    {
        $experience = $this->model->select($this->selected)->find($id);
        $experiences = $this->model
            ->select($this->selected)
            ->where('status', ActivationType::ACTIVE->value)
            ->where('category', $experience->category)
            ->where('id', '!=', $id)
            ->limit($limit)
            ->get();

        return $experiences;
    }

    public function user_all()
    {
        $experiences = auth('user')->user()->experiences()->select($this->selected)->latest()->get();

        return $experiences;
    }

    public function get5Experiences()
    {
        return Experience::select($this->selected)->active()->paginate(5);
    }

    public function create_only($request)
    {
        $request['user_id'] = auth('user')->user()->id;
        $experience = $this->getModel()->create($request->only(
            'title_en',
            'title_ar',
            'description_en',
            'description_ar',
            'about_en',
            'about_ar',
            'location',
            'address_en',
            'address_ar',
            'price',
            'seat_num',
            'exp_rules_en',
            'exp_rules_ar',
            'time_from',
            'time_to',
            'sub_category_id',
            'city_id',
            'area_id',
            'user_id',
            'lat',
            'long'
        ));
        foreach ($request->image as $image) {
            if (isset($image)) {
                $experience->setImage($image);
            }
        }

        return $experience;
    }

    public function update_with_media($request)
    {
        $experience = $this->model->find($request->id);
        $experience->update($request->only(
            'title_en',
            'title_ar',
            'description_en',
            'description_ar',
            'about_en',
            'about_ar',
            'location',
            'address_en',
            'address_ar',
            'price',
            'seat_num',
            'exp_rules_en',
            'exp_rules_ar',
            'time_from',
            'time_to',
            'sub_category_id',
            'city_id',
            'area_id',
            'user_id',
            'lat',
            'long'
        ));

        foreach ($request->image as $image) {
            if (isset($image)) {
                $experience->setImage($image);
            }
        }
    }

    public function checkTitlesIsExists($title_en, $title_ar, $id = null)
    {
        if ($id) {

            $titleStatus['title_en'] = Experience::where('title_en', $title_en)->where('id', '!=', $id)->exists();
            $titleStatus['title_ar'] = Experience::where('title_ar', $title_ar)->where('id', '!=', $id)->exists();
        } else {

            $titleStatus['title_en'] = Experience::where('title_en', $title_en)->exists();
            $titleStatus['title_ar'] = Experience::where('title_ar', $title_ar)->exists();
        }

        return $titleStatus;
    }

    public function getTopRated(AbstractDTO $dto)
    {
        $locale = app()->getLocale();
        return $this->getModel()->when(auth('api')->check(), function ($query) {
            $query->withCount([
                'favourites' => function ($query) {
                    $query->where('user_id', auth('api')->id());
                }
            ]);
        })->when($dto->getType(), function ($query) use ($dto) {

            if ($dto->getType() == ExperienceType::EXPERIENCE->value) {
                $query->where('is_day_use_enabled', 1);
            }

            if ($dto->getType() == ExperienceType::STAY->value) {
                $query->where('is_full_day_enabled', 1);
            }

            if ($dto->getType() == ExperienceType::EXPERIENCE_AND_STAY->value) {
                $query->where('is_full_day_enabled', 1)
                    ->where('is_day_use_enabled', 1);
            }
        })->select([
            'ratables.rate',
            'experiences.id',
            "title_{$locale} as title",
            ($locale === 'zh' ? 'slug_en' : "slug_{$locale}") . ' as slug',
            "title_ar as title_ar",
            "title_en as title_en",
            "description_ar as description_ar",
            "description_en as description_en",
            "description_{$locale} as description",
            "price_after",
            "full_day_price_after",
            "is_day_use_enabled",
            "is_full_day_enabled",
            "city_id",
            "unique_id",
            "slug_en"
        ])->topRated()
            ->distinct('experiences.id')
            ->active()
            ->with(['reviews', 'gallery', 'city'])
            ->leftJoin('ratables', 'ratables.ratable_id', '=', 'experiences.id')
            ->inRandomOrder()
            ->limit($dto->getLimit())
            ->get();
    }

    public function getFeatured(AbstractDTO $dto)
    {
        return $this->getModel()->when(auth('api')->check(), function ($query) {
            $query->withCount([
                'favourites' => function ($query) {
                    $query->where('user_id', auth('api')->id());
                }
            ]);
        })
            ->active()
            ->when($dto->getType(), function ($query) use ($dto) {

                if ($dto->getType() == ExperienceType::EXPERIENCE->value) {
                    $query->where('is_day_use_enabled', 1);
                }

                if ($dto->getType() == ExperienceType::STAY->value) {
                    $query->where('is_full_day_enabled', 1);
                }

                if ($dto->getType() == ExperienceType::EXPERIENCE_AND_STAY->value) {
                    $query->where('is_full_day_enabled', 1)
                        ->where('is_day_use_enabled', 1);
                }
            })
            ->select("*")
            ->rate()
            ->isFeatured()->inRandomOrder()->limit($dto->getLimit())->get();
    }

    public function getExperiences(AbstractDTO $dto, Filters $filters)
    {
        $result = $this->getModel()->select("*")->whereHas("user")->rate()->filter($filters)->where('status', ActivationType::ACTIVE->value)
            ->when(auth('api')->check(), function ($query) {
                $query->withCount([
                    'favourites' => function ($query) {
                        $query->where('user_id', auth('api')->id());
                    }
                ]);
            });
        if ($dto->getIsPaginated()) {
            return $result->paginate($this->getPaginationLimit($dto->getLimit()));
        }
        return $result->limit($this->getPaginationLimit($dto->getLimit()))->get();
    }

    public function filter($request)
    {
        $experience = Experience::Active()
            ->select($this->selected)
            ->whereHas('city', function ($query) use ($request) {
                if (!is_null($request->city)) $query->where('city_id', $request->city)->Active();
            })->whereHas('area', function ($query) use ($request) {
                if (!is_null($request->area)) $query->where('area_id', $request->area)->Active();
            })->whereHas('sub_category', function ($query) use ($request) {
                if (!is_null($request->sub_category)) $query->where('sub_category_id', $request->sub_category)->Active()
                    ->whereHas('category', function ($query) use ($request) {
                        if (!is_null($request->category)) $query->where('category_id', $request->category)->Active();
                    });
            })->get();

        return $experience;
    }

    public function findExperience(AbstractDTO $dto, string $id)
    {
        return $this->getModel()->select("*")->rate()
            ->with('reviews', function ($query) {
                $query->active();
            })->with('times')
            ->when(auth('api')->check(), function ($query) {
                $query->withCount([
                    'favourites' => function ($query) {
                        $query->where('user_id', auth('api')->id());
                    }
                ]);
            })->where('status', ActivationType::ACTIVE->value)->where("id", $id)->first();
    }

    public function findSimilarExperiences($id, $limit = 4)
    {
        $experience = $this->model->where('id', $id)->first();
        return $this->model
            ->select($this->selected)
            ->where('status', ActivationType::ACTIVE->value)
            ->where('category_id', $experience->category_id)
            ->where('id', '!=', $id)
            ->limit($limit)
            ->get();
    }

    public function updateFavourite(UpdateExperienceFavouriteDTO $dto): bool
    {
        $user_id = auth('api')->user()->id;

        $experience = Experience::find($dto->getExperienceId());
        if (!$experience) {
            throw new Exception('not found');
        }
        if ($dto->getFavourite()) {
            $experience->favourites()->sync($user_id);
            return true;
        }
        $experience->favourites()->detach($user_id);
        return false;
    }

    public function addExperienceViewed(?string $experience_id): void
    {
        try {
            $user = auth('api')->user();
            $user->viewedExperiences()->attach($experience_id, [
                'id' => (string)Str::orderedUuid(),
                'user_id' => $user->id,
                'experience_id' => $experience_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Exception $e) {
            Log::error($e->getMessage());
        }
    }

    public function getMinPrice()
    {
        return Experience::selectRaw("MIN(
        CASE
            WHEN is_day_use_enabled = 1 AND is_full_day_enabled = 1 AND price_after != 0 AND full_day_price_after != 0
                THEN LEAST(price_after, full_day_price_after)
            WHEN is_day_use_enabled = 1 THEN price_after
            WHEN is_full_day_enabled = 1 THEN full_day_price_after
            ELSE NULL
        END
        ) as min_starting_price")
            ->value('min_starting_price');
    }

    public function getMaxPrice()
    {
        return Experience::selectRaw("MAX(
        CASE
            WHEN is_day_use_enabled = 1 AND is_full_day_enabled = 1 AND price_after != 0 AND full_day_price_after != 0
                THEN LEAST(price_after, full_day_price_after)
            WHEN is_day_use_enabled = 1 THEN price_after
            WHEN is_full_day_enabled = 1 THEN full_day_price_after
            ELSE NULL
        END
    ) as min_starting_price")
            ->value('min_starting_price');
    }


    public function getExperienceReviews(AbstractDTO $dto, string $experience_id)
    {
        $rate = Rate::where('ratable_id', $experience_id)->active()->orderByDesc('created_at');

        return $dto->getIsPaginated() ? $rate->paginate($this->getPaginationLimit($dto->getLimit())) : $rate->get();
    }

    public function syncCategories($experience, array $getCategoryIds)
    {
        $experience->category()->sync($getCategoryIds);
    }

    public function syncExperienceAmenities($experience, array $serviceData)
    {
        $experience->amenities()->delete();
        $commission = app(ConfigurationRepository::class)->getKey(ConfigurationType::DYNAMIC_COMMISSION->value);
        foreach ($serviceData as $service) {
            $service['price_after'] = getPriceAfter($commission, $service['price']);
            $experience->amenities()->create($service);
        }
    }

    public function updateSecondStep(UpdateStepTwoDTO $dto, string $id)
    {
        $experience = Experience::withDrafts()->find($id);
        $originalData = $experience->getOriginal();
        $experience->update([
            'have_food_menu' => $dto->getOfferFood(),
            'food_menu_en' => $dto->getMenuEn(),
            'food_menu_ar' => $dto->getMenuAr(),

            'is_group_booking_enabled' => $dto->getIsGroupBookingEnabled(),
            'is_day_use_enabled' => $dto->getIsExperienceEnabled(),
            'description_ar' => $dto->getExperience()?->getDescriptionAr(),
            'description_en' => $dto->getExperience()?->getDescriptionEn(),
            'min_guests' => $dto->getExperience()?->getMinGuestNumber(),
            'max_guests' => $dto->getExperience()?->getMaxGuestNumber(),
            'price' => $dto->getExperience()?->getPricePerDayBefore(),
            'price_after' => $dto->getExperience()?->getPricePerDayAfter(),
            'day_use_allow_special_price' => $dto->getExperience()?->getHasSpecialPrice(),
            'day_use_special_price' => $dto->getExperience()?->getSpecialPriceBefore(),
            'day_use_special_price_after' => $dto->getExperience()?->getSpecialPriceAfter(),
            'day_use_days_selected' => $dto->getExperience()?->getSpecialDays(),

            'description_stay_ar' => $dto->getStay()?->getDescriptionAr(),
            'description_stay_en' => $dto->getStay()?->getDescriptionEn(),
            'permitNumber' => $dto->getStay()?->getPermitNumber(),
            'idNumber' => $dto->getStay()?->getIdNumber(),
            'is_full_day_enabled' => $dto->getIsStayEnabled(),
            'full_day_min_guests' => $dto->getStay()?->getMinGuestNumber(),
            'full_day_max_guests' => $dto->getStay()?->getMaxGuestNumber(),
            'full_day_price' => $dto->getStay()?->getPricePerDayBefore(),
            'full_day_price_after' => $dto->getStay()?->getPricePerDayAfter(),
            'full_day_allow_special_price' => $dto->getStay()?->getHasSpecialPrice(),
            'full_day_special_price' => $dto->getStay()?->getSpecialPriceBefore(),
            'full_day_special_price_after' => $dto->getStay()?->getSpecialPriceAfter(),
            'full_day_days_selected' => $dto->getStay()?->getSpecialDays(),
            'current_step' => $dto->getCurrentStep()
        ]);
        $updatedData = $experience->refresh();
        if (hasDataChanged($originalData, $updatedData->getOriginal()) && $experience->status != ActivationType::DRAFT->value) {
            $experience->status = ActivationType::INACTIVE->value;
            $experience->save();
        }
        return $updatedData;
    }

    public function updateStepFour(UpdateStepFourDTO $dto, string $id)
    {
        $experience = Experience::query()->withDrafts()->find($id);
        $originalData = $experience->getOriginal();
        $experience->update([
            'city_id' => $dto->getCityId(),
            'lat' => $dto->getLat(),
            'long' => $dto->getLng(),
            'full_address' => $dto->getAddress(),
            'current_step' => $dto->getCurrentStep()
        ]);
        $updatedData = $experience->refresh();
        if (hasDataChanged($originalData, $updatedData->getOriginal()) && $experience->status != ActivationType::DRAFT->value) {
            $experience->status = ActivationType::INACTIVE->value;
            $experience->save();
        }
        return $updatedData;
    }

    public function findWithDrafts($id)
    {
        return $this->model->where('id', $id)->withDrafts()->first();
    }

    public function getExperienceDetails(string $id): Model
    {
        return Experience::withDrafts()->select('*')->rate()->with(['city', 'reviews', 'user', 'viewers', 'gallery', 'categories', 'amenities', 'times'])->where('experiences.id', $id)->first();
    }

    public function getHostExperiences(AbstractDTO $dto, Filters $filters)
    {
        $result = $this->getModel()->select("*")
            ->withDrafts()
            ->filter($filters)
            ->where('user_id', auth('api')->id());

        return $result->paginate($this->getPaginationLimit($dto->getLimit()));
    }

    public function syncExperienceSpecificDates($experience, array $specific_dates): void
    {
        $experience->specificDates()->delete();
        foreach ($specific_dates as $date) {
            $experience->specificDates()->create(['specific_date' => $date]);
        }
    }
}

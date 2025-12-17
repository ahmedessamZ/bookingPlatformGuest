<?php

namespace App\Filters;

use App\Enum\ExperienceType;
use App\Enum\NumberPeople;
use App\Models\ExperienceView;
use App\Enum\NumberPeopleTypes;
use App\Enum\PreferredTime;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Filters\Filters;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ExperienceFilters extends Filters
{
    /**
     * Registered filters to operate upon.
     *
     * @var array
     */
    protected array $filters = [
        'status', 'search', 'filters', 'category_id', 'type', 'sort', 'number_guests', 'popular_experiences', 'top_rated_experiences'
    ];

    /**
     * Filter the query status.
     *
     * @return Builder
     */
    protected function status(): Builder
    {
        return $this->builder->when($this->request->status, function ($query) {
            $query->where('status', $this->request->status);
        });
    }

    /**
     * Filter the query name.
     *
     * @return Builder
     */
    protected function search(): Builder
    {
        return $this->builder->where(function ($query){
            $search = normalizeArabicSearch($this->request->search);
            $query->where(normalizeArabicSearchQuery("title_ar"), 'LIKE', '%' . $search . '%')
                ->orWhere('title_en', 'LIKE', '%' . $this->request->search . '%')
                ->orWhere('description_en', 'LIKE', '%' . $this->request->search . '%')
                ->orWhere(normalizeArabicSearchQuery("description_ar"), 'LIKE', '%' . $search . '%')
                ->orWhereHas('category', function ($query) use ($search) {
                    $query->where(normalizeArabicSearchQuery("title_ar"), 'LIKE', '%' . $search . '%')
                    ->orWhere('title_en', 'LIKE', '%' . $this->request->search . '%');
                })
                ->orWhereHas('user', function ($q) {
                    $q->where('first_name', 'LIKE', '%' . $this->request->search . '%')
                      ->orWhere('last_name',  'LIKE', '%' . $this->request->search . '%')
                      ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%' . $this->request->search . '%']);
                });
        });
    }

    /**
     * Filter the query name.
     *
     * @return Builder
     */
    protected function filters(): Builder
    {

        return $this->builder
            ->when(isset($this->request->filters['featured']) && $this->request->filters['featured'] == 1, function ($query) {
                $query->active()->where('is_featured', 1);
            })
                ->when(isset($this->request->filters['top_rated']) && $this->request->filters['top_rated'] == 1, function ($query) {
                    $query->topRated();
                })

            ->when(isset($this->request->filters['is_favorite']) && $this->request->filters['is_favorite'] == 1, function ($query) {

                $query->whereHas('favourites', function ($query) {
                    $query->where('user_id', auth('api')->user()->id);
                });
            })
            ->when(isset($this->request->filters['recently_viewed']) && $this->request->filters['recently_viewed'] == 1, function ($query) {
                    $id = auth('api')->user()->id;
                    $experience_ids = ExperienceView::select('*')->distinct('experience_id')->where('user_id', $id)->orderBy("created_at", "DESC")->limit(5)->pluck('experience_id')->toArray();

                    $query->whereIn('id', $experience_ids)->orderBy(\DB::raw('FIELD(`id`,"'.implode('","', $experience_ids).'")'));
            })
            ->when(isset($this->request->filters['category_id']) && $this->request->filters['category_id'] !=null, function ($query) {
                $query->where('category_id',$this->request->filters['category_id']);
            })

            ->when(isset($this->request->filters['city_id']) && $this->request->filters['city_id'] !=null, function ($query) {
                $query->where('city_id',$this->request->filters['city_id']);
            })

            ->when(isset($this->request->filters['time']) && $this->request->filters['time'] !==null, function ($query) {
                $query->whereHas('times', function($q){
                    $q->whereBetween('check_in', [PreferredTime::from($this->request->filters['time'])->getStartTime(),PreferredTime::from($this->request->filters['time'])->getEndTime()]);
                });
            })

            ->when(isset($this->request->filters['min']), function ($query) {
            $query->where(DB::raw($this->getStartingPriceQuery()),'>=',$this->request->filters['min']);
            })

            ->when(isset($this->request->filters['max']), function ($query) {
                $query->where(DB::raw($this->getStartingPriceQuery()),'<=',$this->request->filters['max']);
            })

            ->when(isset($this->request->filters['number_people']) && $this->request->filters['number_people'] !=null, function ($query) {
                $query->when($this->request->filters['number_people'] === NumberPeopleTypes::SOLO->value,function($query){
                    $query->where('min_guests','<=',NumberPeople::SOLO->value);
                })
            ->when($this->request->filters['number_people'] === NumberPeopleTypes::COUPLE->value,function($query){
                $query->where('min_guests','<=',NumberPeople::COUPLE->value);
            })
            ->when($this->request->filters['number_people'] === NumberPeopleTypes::SMALL_GROUP->value,function($query){
                $query->where('min_guests','<=',NumberPeople::SMALL_GROUP_FROM->value)
                    ->where('max_guests','>=',NumberPeople::SMALL_GROUP_TO->value);
            })
            ->when($this->request->filters['number_people'] === NumberPeopleTypes::MEDIUM_GROUP->value,function($query){
                $query->where('min_guests','<=',NumberPeople::MEDIUM_GROUP_FROM->value)
                    ->where('max_guests','>=',NumberPeople::MEDIUM_GROUP_TO->value);
            })
            ->when($this->request->filters['number_people'] === NumberPeopleTypes::LARGE_GROUP->value,function($query){
                $query->where('max_guests','>=',NumberPeople::LARGE_GROUP->value)
                    ->where('min_guests','<=',NumberPeople::LARGE_GROUP->value)
                ;
            });
    })

            ->when(isset($this->request->filters['type']) && $this->request->filters['type'] !== null, function ($query) {
                $query->when($this->request->filters['type'] == 1, function ($query) {
                    $query->where('is_day_use_enabled', 1);
                })->when($this->request->filters['type'] == 2, function ($query) {

                    $query->where('is_full_day_enabled', 1);
                })->when($this->request->filters['type'] == 3, function ($query) {

                    $query->where('is_full_day_enabled', 1)->where('is_day_use_enabled', 1);
                });
            })

            ->when(isset($this->request->filters['check_in']) && isset($this->request->filters['check_out']), function ($query) {
                $all_months=[];
                $all_days=[];
                $dates=[];
                $period = CarbonPeriod::between($this->request->filters['check_in'],$this->request->filters['check_out']);
                foreach ($period as $i => $date) {
                    $dates[$i] = $date->format('Y-m-d');
                    $all_months[$i] = Carbon::parse($dates[$i])->format('M');
                    $all_days[$i] = Carbon::parse($dates[$i])->dayOfWeek;
                }
                $months = array_values($all_months);
                $days= array_unique($all_days);

                $query->where(function ($q) use ($months) {
                    $q->where("all_months",1)
                        ->orWhere(function ($q) use($months) {
                            $q->where("all_months",0);
                            foreach ($months as $month) {
                                $q->whereRaw("FIND_IN_SET(?, which_months)", $month);
                            }
                        });
                });

                $query->where(function ($q) use ($days) {
                    $q->where("all_days",1)
                        ->orWhere(function ($q) use($days) {
                            $q->where("all_days",0);
                            foreach ($days as $day) {
                                $q->whereRaw("FIND_IN_SET(?, which_days)", $day);
                            }

                        });
                });

                $query->whereNotIn('id', function ($query) use ($dates) {
                    $query->select('experience_id')
                        ->from('bookings')
                        ->join('booking_dates','bookings.id','=','booking_dates.booking_id')
                        ->whereIn('booking_dates.booking_date', $dates)
                        ->whereNotIn('status',['rejected','cancel']);
                });

            })

            ->when(isset($this->request->filters['check_in']) xor isset($this->request->filters['check_out']), function ($query) {
                $date = $this->request->filters['check_in'] ?? $this->request->filters['check_out'];
                $month =  Carbon::parse($date)->format('M');
                $day = Carbon::parse($date)->dayOfWeek;

                $query->where(function ($q) use ($month) {
                    $q->where("all_months",1)
                        ->orWhere(function ($q) use($month) {
                            $q->where("all_months",0)
                                ->whereRaw("FIND_IN_SET(?, which_months)", $month);
                        });
                });

                $query->where(function ($q) use ($day) {
                    $q->where("all_days",1)
                        ->orWhere(function ($q) use($day) {
                            $q->where("all_days",0);
                            $q->whereRaw("FIND_IN_SET(?, which_days)", $day);
                        });
                });

                $query->whereNotIn('id', function ($query) use ($date) {
                    $query->select('experience_id')
                        ->from('bookings')
                        ->join('booking_dates', 'bookings.id', '=', 'booking_dates.booking_id')
                        ->where('booking_dates.booking_date','=', $date)
                        ->whereNotIn('status',['rejected','cancel']);
                });
            });


    }

    protected function sort(): Builder{
        return $this->builder
            ->select(["*"])
            ->when(isset($this->request->sort['newest']) && $this->request->sort['newest'] == 1, function ($query) {
                $query->latest();
            })

            ->when(isset($this->request->sort['high_rates']) && $this->request->sort['high_rates'] == 1, function ($query) {
                    $query->rate()->orderBy('rate', 'desc');

            })
            ->when(isset($this->request->sort['price']) && $this->request->sort['price'] !== null , function ($query)  {

               $query->addSelect(DB::raw($this->getStartingPriceQuery('starting_price')))->orderBy('starting_price',$this->request->sort['price']);
            })

            ->when(isset($this->request->sort['near_by']) && $this->request->sort['near_by'] == 1, function ($query) {
                $lat = $this->request->lat;
                $lng = $this->request->lng;
                $query->select(DB::raw("*, ( 3959 * acos( cos( radians('$lat') ) * cos( radians( lat ) ) * cos( radians( `long` ) - radians('$lng') ) + sin( radians('$lat') ) * sin( radians( lat ) ) ) ) AS distance"))
                    ->orderBy('distance');
            });
    }

        private function getStartingPriceQuery($column =''){
        return "(CASE WHEN is_day_use_enabled = 1 AND is_full_day_enabled = 1 AND price_after != 0 AND full_day_price_after != 0 THEN LEAST(price_after, full_day_price_after) WHEN is_day_use_enabled = 1 THEN price_after WHEN is_full_day_enabled = 1 THEN full_day_price_after ELSE NULL END )". ($column != '' ? " AS $column" : '') ;
        }

    /**
     * Filter the query name.
     *
     * @return Builder
     */
    protected function category_id(): Builder
    {
        return $this->builder->whereHas('category', function($query) {
            $query->where('categories.id', $this->request->category_id);
        });
    }

    /**
     * Filter the query name.
     *
     * @return Builder
     */
    protected function type(): Builder
    {

        $builder = $this->builder;
        if ($this->request->type == ExperienceType::EXPERIENCE->value) {
            $builder->where('is_day_use_enabled', 1);
        }

        if ($this->request->type == ExperienceType::STAY->value) {
            $builder->where('is_full_day_enabled', 1);
        }

        return $builder;
    }

    /**
     * Filter the query name.
     *
     * @return Builder
     */
 protected function number_guests(): Builder
{
    $builder = $this->builder;
    if ($this->request->number_guests) {
        $builder = match ((int) $this->request->type) {
            ExperienceType::EXPERIENCE->value => $builder
                ->where('max_guests', '>=', $this->request->number_guests)
                ->where('min_guests', '<=', $this->request->number_guests),
            ExperienceType::STAY->value => $builder
                ->where('full_day_max_guests', '>=', $this->request->number_guests)
                ->where('full_day_min_guests', '<=', $this->request->number_guests),
            default => $builder,
        };

    }

    return $builder;
}

/**
 * Filter featured experiences
 *
 * @return Builder
 */
protected function popular_experiences(): Builder
{
    return $this->builder
        ->when(auth('api')->check(), function ($query) {
            $query->withCount([
                'favourites' => function ($query) {
                    $query->where('user_id', auth('api')->id());
                }
            ]);
        })
        ->active()
        ->isFeatured()
        ->inRandomOrder();
}

/**
 * Filter featured experiences
 *
 * @return Builder
 */
protected function top_rated_experiences(): Builder
{
    return $this->builder
        ->when(auth('api')->check(), function ($query) {
            $query->withCount([
                'favourites' => function ($query) {
                    $query->where('user_id', auth('api')->id());
                }
            ]);
        })
        ->select([
            'ratables.rate',
            'experiences.id',
            'experiences.*'
        ])
        ->topRated()
        ->distinct('experiences.id')
        ->active()
        ->with(['reviews', 'gallery', 'city'])
        ->leftJoin('ratables', 'ratables.ratable_id', '=', 'experiences.id')
        ->inRandomOrder();
}

/**
 * Run all registered filters then apply most-viewed sorting.
 */
public function apply(Builder $builder): Builder
{
    $builder = parent::apply($builder);
    $builder->orderBy('views', 'desc');
    return $builder;
}
}

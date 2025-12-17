<?php

namespace App\Models;

//use App\Models\Booking;
use App\Enum\ActivationType;
use App\Enum\ExperienceMediaType;
use App\Filters\ExperienceFilters;
use App\Models\ExperienceGallery;
use App\Traits\MediaConfiguration;
use App\Traits\MediaConversions;
use App\Traits\UploadMedia;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Models\User;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Experience extends Model implements HasMedia
{
    use HasUuids;
    use SoftDeletes, InteractsWithMedia, MediaConversions, UploadMedia {
        MediaConversions::registerMediaConversions insteadof InteractsWithMedia;
    }
    use HasUuids, InteractsWithMedia;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'category', //
        'guest_space_title', //
        'title_en', //
        'title_ar', //
        'description_en', //
        'description_ar', //
        'description_stay_en', //
        'description_stay_ar', //
        //'bring_status',
        //'bring_describe',
        'min_guests',
        'max_guests', //
        'many_gentlemen',
        'many_ladies',
        'many_child',
        'price', //
        //'gender_only',
        //'host_children',
        'start_time',
        'end_time',
        'all_months',
        'which_months',
        'all_days',
        'which_days',
        'notice_period_cancellation',
        'full_address',
        'lat',
        'long',
        'city_id',
        'status',
        'slug_en',
        'slug_ar',
        'price_after', //
        'user_id',
        'rejection_reason',
        'special_requests',
        'special_requests_ar',
        'special_requests_en',
        'is_featured',
        'category_id',
        'views',
        'is_full_day_enabled',
        'full_day_min_guests',
        'full_day_max_guests',
        'full_day_price',
        'full_day_price_after',
        'full_day_special_price',
        'full_day_special_price_after',
        'full_day_days_selected',
        'full_day_check_in_time',
        'full_day_check_out_time',
        'full_day_allow_special_price',
        'is_day_use_enabled',
        'day_use_allow_special_price',
        'day_use_special_price',
        'day_use_special_price_after',
        'day_use_days_selected',
        'unique_id',
        'have_food_menu',
        'food_menu_ar',
        'food_menu_en',
        'map_response',
        'current_step',
        'is_group_booking_enabled'
    ];

    protected $dates = ['deleted_at'];
    protected $casts = [
        "map_response" => "array",
        'id' => 'string',
    ];

    public function resolveRouteBindingQuery($query, $value, $field = null)
    {
        if ($field === 'id') {
            return $query->where('id', $value);
        }
        return parent::resolveRouteBindingQuery($query, $value, $field);
    }

    public function webUrl()
    {
        return LaravelLocalization::localizeUrl('experience/' . $this->unique_id . '/' . $this->slug_en);
    }


    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('experiences_galleries')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('thumb')
                    ->quality(70);
                //                    ->width(50)
                //                    ->height(50);
            });
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Get the maximum unique_id
            $maxIdRecord = DB::table('experiences')->max('unique_id');
            // Set the next unique_id
            $model->unique_id = $maxIdRecord ? $maxIdRecord + 1 : 1001;
        });

        static::addGlobalScope(new NotDraftScope);
    }

    //    public function gallery()
    //    {
    //        return $this->hasMany(ExperienceGallery::class, 'experience_id');
    //    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function experience(): BelongsTo
    {
        return $this->belongsTo(Experience::class);
    }

    public function category()
    {
        return $this->belongsToMany(Category::class, 'experience_categories', 'experience_id', 'category_id')
            ->using(ExperienceCategory::class)
            ->withTimestamps();
    }


    public function city()
    {
        return $this->belongsTo(City::class)->withDefault([
            'id' => '0',
            'name_en' => 'City Not Found',
            'name_ar' => 'المدينة غير موجودة'
        ]);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'experience_id');
    }

    public function reviews()
    {
        return $this->hasMany(Rate::class, 'ratable_id', 'id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'experience_categories', 'experience_id', 'category_id')
            ->using(ExperienceCategory::class)
            ->withTimestamps();
    }

    public function favourites()
    {
        return $this->belongsToMany(User::class, 'favourables', 'experience_id', 'user_id')->withTimestamps();
    }

    public function getStartTimeAttribute($time)
    {
        return Carbon::parse($time)->translatedFormat('g:i A');
    }

    public function getEndTimeAttribute($time)
    {
        return Carbon::parse($time)->translatedFormat('g:i A');
    }

    public function getFullDayCheckInTimeAttribute($time)
    {
        return Carbon::parse($time)->translatedFormat('g:i A');
    }

    public function getFullDayCheckOutTimeAttribute($time)
    {
        return Carbon::parse($time)->translatedFormat('g:i A');
    }

    public function isFav()
    {
        if (auth('user')->check())
            return $this->favourites()->where('user_id', auth('user')->user()->id)->first() !== null;
        else
            return;
    }

    public function isBooked($date)
    {
        $booking = $this->bookings()->where('status', 'accepted')->first();
        if ($booking !== null) {
            $booking_date = $booking->dates()->where('booking_date', '=', $date)->first();

            if ($booking_date) return true;
        }

        return false;
    }

    public function addThumb($file)
    {
        foreach ($this->media as $media) {  // Delete old images before updating
            $this->deleteMedia($media->id);
        }
        $this->addMedia($file)->toMediaCollection('image');
    }

    public function amenities(): HasMany
    {
        return $this->hasMany(Amenity::class, 'experience_id');
    }

    /**
     * @return float
     */
    public function getStartingPriceAttribute()
    {
        $dayUsePrice = $this->is_day_use_enabled ? $this->price_after : null;
        $fullDayPrice = $this->is_full_day_enabled ? $this->full_day_price_after : null;

        // Filter out null values
        $prices = array_filter([$dayUsePrice, $fullDayPrice], function ($value) {
            return !is_null($value);
        });

        // Return the minimum value from the filtered array
        return min($prices);
    }

    public function setTitleEnAttribute($value)
    {
        $this->attributes['title_en'] =  trim(preg_replace('/\s+/', ' ', $value));
    }

    public function setTitleArAttribute($value)
    {
        $this->attributes['title_ar'] =  trim(preg_replace('/\s+/', ' ', $value));
    }

    /**
     * Get the user's first name.
     *
     * @param  string  $value
     * @return string
     */
    public function getUrlAttribute($value): string
    {
        return LaravelLocalization::localizeUrl('experience/' . $this->unique_id . '/' . $this->slug_en);
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        return $this->gallery
            ->where('is_featured', true)
            ->first()
            ->medium_url ?? $this->gallery->first()->medium_url ?? '';
    }

    public function getDescriptionAttribute(): string
    {
        if (Config::get('app.locale') == 'en') {
            if ($this->is_full_day_enabled == 1 && $this->is_day_use_enabled == 0) {
                $description = $this->description_stay_en;
            } else {
                $description = $this->description_en;
            }
        } else {
            if ($this->is_full_day_enabled == 1 && $this->is_day_use_enabled == 0) {
                $description = $this->description_stay_ar;
            } else {
                $description = $this->description_ar;
            }
        }
        return $description ?? ' ';
    }

    public function scopeIsFeatured($query)
    {
        $query->where('is_featured', ActivationType::ACTIVE->value);
    }


    public function getFavouriteCount()
    {
        if (auth('api')->check()) {
            $id = auth()->guard('api')->id();
            return $this->favourites()->where('user_id', $id)->count();
        }
        return 0;
    }

    public function viewers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'experience_views')->withTimestamps();
    }
    public function scopeRate(Builder $query)
    {
        $query->addSelect(DB::raw("(SELECT AVG(ratables.rate) FROM ratables WHERE ratables.ratable_id = experiences.id AND ratables.activation = 1) as rate"));
    }
    public function scopeTopRated(Builder $query)
    {
        $query->where(DB::raw("(SELECT AVG(ratables.rate) FROM ratables WHERE ratables.ratable_id = experiences.id AND ratables.activation = 1)"), ">=", 4);
    }

    public function gallery()
    {
        return $this->hasMany(ExperienceGallery::class, 'experience_id')
            ->orderByDesc('is_featured');
    }

    public function scopeActive($query)
    {
        $query->where('status', ActivationType::ACTIVE->value);
    }

    public function setImage(?string $image)
    {
        if (empty($image)) return;
        $option = new MediaConfiguration();

        foreach ($this->media as $media) {  // Delete old images before updating
            $this->deleteMedia($media->id);
        }

        $this->addAttachment($image, ExperienceMediaType::IMAGE->value, $option);
    }

    //image
    public function getImageAttribute()
    {
        return $this->getFirstMedia(ExperienceMediaType::IMAGE->value);
    }

    public function getImagesAttribute()
    {
        return $this->getMedia(ExperienceMediaType::IMAGE->value);
    }

    /**
     * Apply all relevant Sizes filters
     *
     * @param Builder $query
     * @param ExperienceFilters $filters
     */
    public function scopeFilter(Builder $query, ExperienceFilters $filters): Builder
    {
        return $filters->apply($query);
    }

    public function scopeWithDrafts($query)
    {
        return $query->withoutGlobalScope(NotDraftScope::class);
    }

    public function images()
    {
        return $this->hasMany(Media::class, 'model_id')
            ->where('collection_name', 'experiences_galleries')
            ->where('model_type', 'App\Models\Experience');
    }
    public function getIsFeaturedImage()
    {
        return $this->images()->where(function ($query) {
            $query->whereJsonContains('custom_properties', ['is_featured' => true])->orWhereJsonContains('custom_properties', ['is_featured' => 1]);
        })->first() ?? $this->images()->first();
    }
    public function times(): HasMany
    {
        return $this->hasMany(ExperienceTime::class);
    }

    public function specificDates(): HasMany
    {
        return $this->hasMany(SpecificDay::class, 'experience_id');
    }
}

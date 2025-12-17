<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class ExperienceAmenities extends Model implements HasMedia
{

    use SoftDeletes, InteractsWithMedia, HasUuids;

    protected $fillable = [
        'experience_id',
        'name_ar',
        'name_en',
        'available_quantity',
        'price',
        'price_after',
    ];

    public function experience(): BelongsTo
    {
        return $this->belongsTo(Experience::class);
    }

}

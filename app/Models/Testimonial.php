<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Testimonial extends Model  implements HasMedia
{
    use InteractsWithMedia,HasUuids;

    protected $fillable=[
        'name',
        'name_ar',
        'city',
        'rating',
        'title',
        'title_ar',
        'description',
        'description_ar',
        'image',
        'sort',
        'activation',
        'jop_title',
        'experience_id'
    ];
    public function experience()
    {
        return $this->hasOne(Experience::class, 'id', 'experience_id');
    }
    protected static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['experience']);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('testimonials')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('thumb')
                    ->width(50)
                    ->height(50);
            });
    }
}

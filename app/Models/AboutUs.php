<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class AboutUs extends Model implements HasMedia
{
    use InteractsWithMedia,HasUuids;

    protected $fillable = ['title_en', 'title_ar', 'description_en', 'description_ar', 'activation', 'sort'];

    public function scopeActive($query)
    {
        $query->where('activation', 1);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('about-us')
            ->registerMediaConversions(function (\Spatie\MediaLibrary\MediaCollections\Models\Media $media) {
                $this
                    ->addMediaConversion('thumb')
                    ->width(50)
                    ->height(50);
            });
    }

}

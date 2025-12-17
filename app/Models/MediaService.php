<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaService extends Setting implements HasMedia
{
    use InteractsWithMedia;
    protected $table = 'settings';

    protected static function booted()
    {
        static::addGlobalScope('media_service', function ($query) {
            $query->where('key', 'media_title_en')
                ->orWhere('key', 'media_description_en')
                ->orWhere('key', 'media_title_ar')
                ->orWhere('key', 'media_image')
                ->orWhere('key', 'media_description_ar');
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('media_image')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('thumb')
                    ->width(50)
                    ->height(50);
            });
    }
}

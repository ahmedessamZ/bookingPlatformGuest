<?php

namespace App\Traits;

use App\Enum\MediaOptions;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Trait MediaConversions
 *
 * @package App\Foundation\Traits\Media
 * @extends InteractsWithMedia
 */
trait MediaConversions
{

    public bool $registerMediaConversionsUsingModelInstance = true; // enable read model properties inside @registerMediaConversions

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion(MediaOptions::THUMBNAIL_CONVERSION->value)
            ->width(368)
            ->height(232)
            ->sharpen(10)
            ->nonQueued();
    }

}

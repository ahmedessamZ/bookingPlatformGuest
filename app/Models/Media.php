<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Media extends Model implements HasMedia
{
    use InteractsWithMedia, HasUuids;
    protected $table = 'medias';
    protected  $fillable = [
        'title_ar',
        'title_en',
        'url',
        'video_url',
        'activation',
        'date',
        'description_ar',
        'description_en',
        'content_ar',
        'content_en'
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('media_image');
        $this->addMediaCollection('logo');
    }
}

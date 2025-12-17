<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Slider extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $fillable = ['title', 'title_ar', 'sort', 'activation', 'created_at', 'updated_at', 'description_ar', 'description_en', 'tag_ar', 'tag_en'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images');
    }
}

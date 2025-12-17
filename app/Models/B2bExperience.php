<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Enum\B2bEnum;

class B2bExperience extends Model implements HasMedia
{
    use InteractsWithMedia, HasUuids;

    protected $fillable = [
        'title_en', 
        'title_ar', 
        'slug',
        'description_en', 
        'description_ar', 
        'type', 
        'activation', 
        'sort'
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('thumb')
                    ->width(50)
                    ->height(50);
            });
        $this->addMediaCollection('cover')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('thumb')
                    ->width(50)
                    ->height(50);
            });
    }   

    protected function url()
    {
        return route('b2b.show', $this->slug);
    }

    public function scopeActive($query, bool $status = true)
    {
        return $query->where('activation', $status);
    }

    public function scopeType($query, int $type)
    {
        return $query->where('type', $type);
    }

    public function scopeSort($query, int $sort)
    {
        return $query->where('sort', $sort);
    }
}

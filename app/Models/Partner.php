<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Partner extends Model implements HasMedia
{
    use HasUuids, InteractsWithMedia;

    protected $fillable = ['title','url','activation'];

    public function scopeActive($query)
    {
        $query->where('activation', 1);
    }
    
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('partner')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('thumb')
                    ->width(50)
                    ->height(50);
            });
    }
}

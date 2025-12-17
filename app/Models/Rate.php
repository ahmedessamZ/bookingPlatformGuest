<?php

namespace App\Models;

use App\Traits\MediaConversions;
use App\Traits\UploadMedia;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Rate extends Model implements HasMedia
{
    use HasUuids;
    use InteractsWithMedia, MediaConversions, UploadMedia {
        MediaConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    // Add collection with name review_image
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image');
    }

    protected $table = 'ratables';

    protected $fillable = ['user_id', 'ratable_id', 'ratable_type', 'rate', 'description', 'activation'];

    /**
     * Get the ratable entity that the favourite belongs to.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function rateable()
    {
        return $this->morphTo('ratables', 'ratable_type', 'ratable_id');
    }

    public function user()
    {

        return $this->belongsTo(User::class, 'user_id');
    }

    public function experience()
    {
        return $this->belongsTo(Experience::class, 'ratable_id');
    }

    public function scopeActive($query)
    {
        $query->where('activation', 1);
    }
}

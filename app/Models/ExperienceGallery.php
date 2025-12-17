<?php

namespace App\Models;


use App\Traits\MediaConversions;
use App\Traits\UploadMedia;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ExperienceGallery extends Model implements HasMedia
{
    use  InteractsWithMedia, MediaConversions, UploadMedia {
        MediaConversions::registerMediaConversions insteadof InteractsWithMedia;
    }
    use HasUuids, InteractsWithMedia;

    protected $table = 'experience_galleries';

    protected $fillable = [
        'experience_id',
        'medium_url',
        'large_url',
        'is_featured',
        "is_video"
    ];

    protected $casts = ["is_video" => "boolean"];

    /**
     * Register media collections
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->useDisk('experiences_galleries');
    }

    /**
     * Register media conversions
     */
    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->quality(70)
            ->nonQueued();

    }

    public function getMediumUrlAttribute($image)
    {
        return $this->getImage($image);
    }
    public function getLargeUrlAttribute($image)
    {
        return $this->getImage($image);
    }

    protected $appends = ['medium_url', 'large_url'];


    /**
     * @param $image
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\UrlGenerator|string
     */
    public function getImage($image)
    {
        return $image ? config('filesystems.disks.s3.url') . $image : url('img-Booking.png');
    }

    public function experience()
    {
        return $this->belongsTo(Experience::class, 'experience_id');
    }

    public function isVideo()
    {
        return $this->is_video;
    }

    public function scopeIsFeatured($query, bool $featured = true)
    {
        return $query->where('is_featured', $featured);
    }

    public function getMimeType()
    {
        $extension = strtolower(pathinfo($this->large_url, PATHINFO_EXTENSION));
        $mimeTypes = [
            // Images
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'bmp' => 'image/bmp',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'tif' => 'image/tiff',
            'tiff' => 'image/tiff',
            'heic' => 'image/heic',
            // Videos
            'mp4' => 'video/mp4',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',
            'wmv' => 'video/x-ms-wmv',
            'mkv' => 'video/x-matroska',
            'webm' => 'video/webm',
        ];
        return $mimeTypes[$extension] ?? 'image/jpeg';
    }
}

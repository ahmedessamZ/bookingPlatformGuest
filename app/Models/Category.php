<?php

namespace App\Models;

use App\Enum\ActivationTypes;
use App\Enum\CategoryMediaTypes;
use App\Traits\MediaConfiguration;
use App\Traits\MediaConversions;
use App\Traits\UploadMedia;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Category extends Model implements HasMedia
{
    use HasUuids;
    use InteractsWithMedia, MediaConversions, UploadMedia {
        MediaConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    protected $fillable = ["title_en", "title_ar", 'activation'];

    public function experiences()
    {
        return $this->belongsToMany(Experience::class, 'experience_categories', 'category_id', 'experience_id')
            ->using(ExperienceCategory::class)
            ->where('status', ActivationTypes::ACTIVE->value)
            ->withTimestamps();
    }

    public function getImageAttribute()
    {
        return $this->getFirstMediaUrl(CategoryMediaTypes::CATEGORY_IMAGE->value);
    }

    public function setImage($image)
    {
        if (empty($image)) return;
        $option = new MediaConfiguration();
        $option->setClearOthers(true);
        $this->addAttachment($image, CategoryMediaTypes::CATEGORY_IMAGE, $option);
    }
}

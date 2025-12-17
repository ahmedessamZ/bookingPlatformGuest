<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Models\Author;

/**
 * @method static Builder|Blog status(bool $status = true) Filter blogs by status
 * @method static Builder|Blog popular(bool $status = true) Filter popular blogs
 * @method static Builder|Blog cover(bool $status = true) Filter cover blogs
 * @method Builder|Blog belongsTo(Author $author) Get the author of the blog
 */
class Blog extends Model implements HasMedia
{
    use InteractsWithMedia, HasUuids;

    protected $table = 'blog';

    protected $fillable = ['title_ar', 'title_en', 'content_ar', 'content_en', 'author_id', 'status', 'is_popular', 'is_cover', 'slug'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->registerMediaConversions(function (Media $media) {
                $this
                    ->addMediaConversion('thumb')
                    ->width(500)
                    ->height(500);
            });

        $this->addMediaCollection('wide_image');
    }

    protected function url()
    {
        return route('blog.show', $this->slug);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function scopeActive($query, bool $status = true): Builder
    {
        return $query->where('status', $status);
    }

    public function scopePopular($query, bool $status = true): Builder
    {
        return $query->where('is_popular', $status);
    }

    public function scopeCover($query, bool $status = true): Builder
    {
        return $query->where('is_cover', $status);
    }
}

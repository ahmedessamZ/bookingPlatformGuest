<?php

namespace App\Repositories;

use App\Models\Blog;
use App\Repositories\Interfaces\BlogRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class BlogRepository extends Repository implements BlogRepositoryInterface
{
    private const POPULAR_LIMIT = 3;
    private const PAGINATE_LIMIT = 9;

    public function __construct(Blog $model)
    {
        parent::__construct($model);
    }

    /**
     * Get list of active blogs
     */
    public function list()
    {
        return $this->model->active()->popular(false)->cover(false)->latest()->paginate(self::PAGINATE_LIMIT);
    }

    /**
     * Get cover blog post
     */
    public function getCover(): ?Blog
    {
        return $this->model->active()->cover()->latest()->first();
    }

    /**
     * Get popular blog posts
     */
    public function getPopular(): Collection
    {
        return $this->model->active()->popular()
            ->latest()
            ->take(self::POPULAR_LIMIT)
            ->get();
    }

    public function getBySlug(string $slug): ?Blog
    {
        return $this->model->active()->where('slug', $slug)->firstOrFail();
    }

    public function getLatestTwoBlogsForHosts()
    {
        return $this->model->active()->latest()->take(2)->get();
    }
}

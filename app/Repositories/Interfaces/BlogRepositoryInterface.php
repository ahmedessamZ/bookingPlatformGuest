<?php

namespace App\Repositories\Interfaces;

use App\Models\Blog;

interface BlogRepositoryInterface extends RepositoryInterface
{
    public function list();

    public function getCover();

    public function getPopular();

    public function getBySlug(string $slug): ?Blog;

    public function getLatestTwoBlogsForHosts();
}

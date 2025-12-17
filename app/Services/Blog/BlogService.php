<?php

namespace App\Services\Blog;


use App\DTOs\Common\AbstractDTO;
use App\Repositories\Interfaces\BlogRepositoryInterface;

class BlogService
{
    private $blogRepository;

    public function __construct(BlogRepositoryInterface $blogRepository)
    {
        $this->blogRepository = $blogRepository;
    }

    public function setDto(AbstractDTO $DTO): self
    {
        $this->dto = $DTO;
        return $this;
    }

    public function list()
    {
        return $this->blogRepository->list();
    }

    public function getCover()
    {
        return $this->blogRepository->getCover();
    }

    public function getPopular()
    {
        return $this->blogRepository->getPopular();
    }

    public function getBySlug(string $slug)
    {
        return $this->blogRepository->getBySlug($slug);
    }

    public function getLatestTwoBlogsForHosts()
    {
        return $this->blogRepository->getLatestTwoBlogsForHosts();
    }
}

<?php

namespace App\Repositories\Interfaces;


interface FaqRepositoryInterface extends RepositoryInterface
{
    /**
     * @param int $app_type
     * @return mixed
     */
    public function getFaqData();

    public function getBySlug(string $slug);

    public function getBySlugHost(string $slug);
}

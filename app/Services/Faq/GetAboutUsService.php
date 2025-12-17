<?php

namespace App\Services\Faq;

use App\Repositories\Interfaces\AboutUsRepositoryInterface;

class GetAboutUsService
{
    public AboutUsRepositoryInterface $aboutUsRepository;


    public function __construct(
        AboutUsRepositoryInterface $aboutUsRepository
    )
    {
        $this->aboutUsRepository = $aboutUsRepository;
    }

    final public function execute()
    {
        return $this->aboutUsRepository->getAboutUs();
    }
}

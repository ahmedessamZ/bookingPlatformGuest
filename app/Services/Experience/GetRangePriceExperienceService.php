<?php

namespace App\Services\Experience;


use App\Repositories\ExperienceRepository;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\DTOs\Common\AbstractDTO;

class GetRangePriceExperienceService
{
    private $experienceRepository;

    public function __construct(ExperienceRepositoryInterface $experienceRepository)
    {
        $this->experienceRepository = $experienceRepository;
    }



    public function getMin()
    {
        return $this->experienceRepository->getMinPrice();
    }

    public function getMax()
    {
        return $this->experienceRepository->getMaxPrice();
    }


}

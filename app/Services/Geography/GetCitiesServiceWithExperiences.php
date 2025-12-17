<?php

namespace App\Services\Geography;

use App\Repositories\Interfaces\CityRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class GetCitiesServiceWithExperiences
{
    public CityRepositoryInterface $cityRepository;
    protected ?Collection $cities_with_experiences;
    protected ?Collection $cities_with_stays;

public function __construct(CityRepositoryInterface  $cityRepository)
{
    $this->cityRepository = $cityRepository;
}
public function execute(): void {
    $this->cities_with_experiences = $this->cityRepository->allWithExperiences();
    $this->cities_with_stays = $this->cityRepository->allWithStays();
}

    /**
     * @return Collection|null
     */
    public function getCitiesWithExperiences(): ?Collection
    {
        return $this->cities_with_experiences;
    }

        /**
     * @return Collection|null
     */
    public function getCitiesWithStays(): ?Collection
    {
        return $this->cities_with_stays;
    }
}

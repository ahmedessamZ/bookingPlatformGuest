<?php

namespace App\Services\Geography;

use App\Repositories\Interfaces\CityRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class GetCitiesService
{
    public CityRepositoryInterface $cityRepository;
    protected ?Collection $cities;
public function __construct(CityRepositoryInterface  $cityRepository)
{
    $this->cityRepository = $cityRepository;
}
public function execute(): void {
    $this->cities = $this->cityRepository->all();
}

    /**
     * @return Collection|null
     */
    public function getCities(): ?Collection
    {
        return $this->cities;
    }
}

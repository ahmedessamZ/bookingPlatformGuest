<?php

namespace App\Services\Geography;

use App\Repositories\Interfaces\CountryRepositoryInterface;
use Illuminate\Support\Collection;

class ListCountriesService
{
    protected ?Collection $data;
    public $countryRepository;

    public function __construct(CountryRepositoryInterface $countryRepository)
    {
        $this->countryRepository = $countryRepository;
    }

    public function execute(): void
    {
        $this->data = $this->countryRepository->all();
    }

    public function getData(): ?Collection
    {
        return $this->data;
    }
}

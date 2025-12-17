<?php

namespace App\Services\Geography;


use App\Repositories\Interfaces\CurrencyRepositoryInterface;
use Illuminate\Support\Collection;

class ListCurrenciesService
{
    protected ?Collection $data;
    public $currencyRepository;

    public function __construct(CurrencyRepositoryInterface $currencyRepository)
    {
        $this->currencyRepository = $currencyRepository;
    }

    public function execute(): void
    {
        $this->data = $this->currencyRepository->all();
    }

    public function getData(): ?Collection
    {
        return $this->data;
    }
}

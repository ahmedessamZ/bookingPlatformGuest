<?php

namespace App\Services\Configuration;

use App\Repositories\Interfaces\ConfigurationRepositoryInterface;

class GetKeyService
{
    public $configurationRepository;
    public string $key;
    public $data;

    public function __construct(ConfigurationRepositoryInterface $configurationRepository)
    {
        $this->configurationRepository = $configurationRepository;
    }

    function execute(): void
    {
        $this->data = $this->configurationRepository->getKey($this->key);
    }

    function setKey(string $key): self
    {
        $this->key = $key;
        return $this;
    }

    function getData()
    {
        return $this->data;
    }
}

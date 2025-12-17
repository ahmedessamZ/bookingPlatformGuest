<?php

namespace App\Services\Geography;

use App\Repositories\Interfaces\AreaRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class GetAreasService
{
    public AreaRepositoryInterface $areaRepository;
    protected ?Collection $areas;
    public function __construct(AreaRepositoryInterface $areaRepository)
    {
        $this->areaRepository = $areaRepository;
    }

    public function execute(): void
    {
      $this->areas = $this->areaRepository->get_areas();
    }

    public function getAreas(): ?Collection{
        return $this->areas;
    }
}

<?php

namespace App\DTOs\Host\Experience\StepFour;

use App\DTOs\Common\AbstractDTO;
use App\Enum\ExperienceSteps;

class UpdateStepFourDTO extends AbstractDTO
{
    protected ?string $city_id;
    protected ?float $lat;
    protected ?float $lng;
    protected ?string $address;

    public function getCityId(): ?string
    {
        return $this->city_id;
    }

    public function getLat(): ?float
    {
        return $this->lat;
    }

    public function getLng(): ?float
    {
        return $this->lng;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function getCurrentStep(): int
    {
        return ExperienceSteps::STEP_FOUR->value;
    }

    protected function map(array $data): bool
    {
        $this->city_id = getIfSet($data, "city_id");
        $this->lat = getIfSet($data, "lat");
        $this->lng = getIfSet($data, "lng");
        $this->address = getIfSet($data, "address");

        return true;
    }
}

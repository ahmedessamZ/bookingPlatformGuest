<?php


namespace App\Services\Experience;


use App\DTOs\Host\Experience\StepTwo\UpdateStepTwoDTO;
use App\Enum\ConfigurationType;
use App\Models\ExperienceTime;
use App\Repositories\ConfigurationRepository;
use App\Repositories\ExperienceTimeRepository;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\Repositories\Interfaces\ExperienceTimeRepositoryInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;

class UpdateExperienceStepTwoService
{
    private UpdateStepTwoDTO $dto;
    private string $id;

    public function __construct(
        private readonly ExperienceRepositoryInterface $experienceRepository,
        private readonly ConfigurationRepository $configurationRepository,
        private readonly ExperienceTimeRepositoryInterface          $experienceTimeRepository,
        private readonly CheckExperiencePermitNumber $permitChecker
    )
    {
    }

    public function setDTO(UpdateStepTwoDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function setId(string $id): self
    {
        $this->id = $id;
        return $this;
    }

    /**
     * @throws ConnectionException
     */
    public function execute(): void
    {
        try {
            if ($this->dto->getStay()?->getPermitNumber() && $this->dto->getStay()?->getIdNumber() && app()->environment('production'))
                $this->permitChecker->execute(
                    $this->dto->getStay()->getPermitNumber(),
                    $this->dto->getStay()->getIdNumber()
                );
        }catch (ConnectionException $e){
            throw $e;
        }


        $this->dto->getExperience()?->setPricePerDayAfter($this->calculatePriceAfterCommission($this->dto->getIsExperienceEnabled(), $this->dto->getExperience()->getPricePerDayBefore()));
        $this->dto->getStay()?->setPricePerDayAfter($this->calculatePriceAfterCommission($this->dto->getIsStayEnabled(), $this->dto->getStay()->getPricePerDayBefore()));

        $this->dto->getExperience()?->setSpecialPriceAfter($this->calculatePriceAfterCommission($this->dto->getExperience()->getHasSpecialPrice(), $this->dto->getExperience()->getSpecialPriceBefore()));
        $this->dto->getStay()?->setSpecialPriceAfter($this->calculatePriceAfterCommission($this->dto->getStay()->getHasSpecialPrice(), $this->dto->getStay()->getSpecialPriceBefore()));
        DB::transaction(function () {
            $this->experienceRepository->updateSecondStep($this->dto, $this->id);
            $this->experienceTimeRepository->store($this->id, $this->dto);
        });

    }

    private function calculatePriceAfterCommission($is_enabled, $price_before): ?float
    {
        if (!$is_enabled) {
            return null;
        }
        $commission = $this->configurationRepository->getKey(ConfigurationType::DYNAMIC_COMMISSION->value);
        return getPriceAfter($commission, $price_before);
    }

}

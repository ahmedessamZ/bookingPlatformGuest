<?php

namespace App\DTOs\Host\Experience\StepFive;

use App\DTOs\Common\AbstractDTO;

class UpdateExperienceStepFiveDto extends AbstractDTO
{
    protected array $images;
    protected ?string $video;
    const CURRENT_STEP = null;
    final public function toArray(): array
    {
        return [
            'images' => $this->images,
            'video' => $this->video,
        ];
    }

    public function getImages(): array
    {
        return $this->images;
    }

    public function getVideo(): ?string
    {
        return $this->video;
    }

    public function getCurrentStep(): ?int
    {
        return self::CURRENT_STEP;
    }
    final protected function map(array $data): bool
    {
        $this->images = $data['images'];
        $this->video = $data['video'] ?? null;

        return true;
    }
}

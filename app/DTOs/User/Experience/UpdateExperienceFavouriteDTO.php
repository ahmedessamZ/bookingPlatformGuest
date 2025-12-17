<?php

namespace App\DTOs\User\Experience;


use App\DTOs\Common\AbstractDTO;

class UpdateExperienceFavouriteDTO extends AbstractDTO
{
    protected ?string $experience_id;
    protected ?bool $is_favorite;

    /**
     * @return string|null
     */
    public function getExperienceId(): ?string
    {
        return $this->experience_id;
    }

    /**
     * @return string|null
     */
    public function getFavourite(): ?bool
    {
        return $this->is_favorite;
    }

    /**
     * @return array
     */
    final public function toArray(): array
    {
        return [];
    }

    final protected function map(array $data): bool
    {
        $this->experience_id = getIfSet($data, 'experience_id');
        $this->is_favorite = getIfSet($data, 'is_favorite');
        return true;
    }

}

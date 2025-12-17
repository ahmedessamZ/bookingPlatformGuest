<?php

namespace App\DTOs\User\Experience;



use App\DTOs\Common\AbstractDTO;

class GetCategoryDto extends AbstractDTO
{
    /**
     * @return array
     */
    final public function toArray(): array
    {
        return [];
    }

    final protected function map(array $data): bool
    {
        return true;
    }

    protected function setDto(array $data): bool
    {
      return true;
    }
}

<?php

namespace App\DTOs\Host\Experience;


use App\DTOs\Common\AbstractDTO;

class GetExperienceDto extends AbstractDTO
{
    protected ?string $search;
    protected ?array $filters;

    /**
     * @return string|null
     */
    public function getSearch(): ?string
    {
        return $this->search;
    }

    /**
     * @return array|null
     */
    public function getFilters(): ?array
    {
        return $this->filters;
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
        $this->search = getIfSet($data, 'search');
        $this->filters = getIfSet($data, 'filters');
        return true;
    }

}

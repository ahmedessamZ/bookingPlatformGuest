<?php

namespace App\DTOs\User\Experience;


use App\DTOs\Common\AbstractDTO;

class GetExperienceDto extends AbstractDTO
{
    protected ?int $type;
    protected ?string $category_id;
    protected ?string $search;
    protected ?array $filters;


    /**
     * @return int|null
     */
    public function getType(): ?int
    {
        return $this->type;
    }

    /**
     * @return string|null
     */
    public function getCategoryId(): ?string
    {
        return $this->category_id;
    }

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
        $this->type = getIfSet($data, 'type');
        $this->search = getIfSet($data, 'search');
        $this->category_id = getIfSet($data, 'category_id');
        $this->filters = getIfSet($data, 'filters');
        return true;
    }

}

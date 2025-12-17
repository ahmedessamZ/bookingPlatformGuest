<?php

namespace App\DTOs\Common;

use Symfony\Component\Console\Exception\InvalidArgumentException;

abstract class AbstractDTO
{
    protected ?array $include;
    protected ?bool $paginated;
    protected ?int $limit;



    public function __construct(array $data)
    {
        if (!$this->map($data)) {
            throw new InvalidArgumentException('There\'e are missing data please check your request');
        }
        $this->paginated = $data['paginated'] ?? true;

        $this->limit = $data['limit'] ?? null;

    }

    abstract protected function map(array $data): bool;

    public function getIsPaginated(): bool
    {
        return $this->paginated;
    }

    /**
     * @return int|null
     */
    public function getLimit(): ?int
    {
        return $this->limit;
    }

}


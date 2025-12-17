<?php

namespace App\Services\Experience;


use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\DTOs\Common\AbstractDTO;

class GetCategoriesService
{
    private AbstractDTO $dto;
    private string $type;
    private $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }


    public function setDto(AbstractDTO $DTO): self
    {
        $this->dto = $DTO;
        return $this;
    }

    public function execute()
    {
        return $this->categoryRepository->getHasExperience($this->dto);
    }

}

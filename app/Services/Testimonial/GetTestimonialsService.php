<?php

namespace App\Services\Testimonial;

use App\DTOs\Common\AbstractDTO;
use App\Repositories\Interfaces\testimonialRepositoryInterface;

class GetTestimonialsService
{
    private AbstractDTO $dto;
    private $testimonialRepository;

    
    public function __construct(testimonialRepositoryInterface $testimonialRepository)
    {
        $this->testimonialRepository = $testimonialRepository;
    }

    public function setDto(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    public function execute()
    {
        return $this->testimonialRepository->get($this->dto);
    }

}

<?php

namespace App\Services\Faq;


use App\Repositories\Interfaces\FaqRepositoryInterface;
use App\DTOs\Common\AbstractDTO;
use Illuminate\Database\Eloquent\Collection;

class GetFaqBySlugHostService
{
    public FaqRepositoryInterface $faqRepository;
    private AbstractDTO $dto;
    private $content;

    /**
     * GetAdminsService constructor
     * @param FaqRepositoryInterface $faqRepository
     */
    public function __construct(
        FaqRepositoryInterface $faqRepository
    )
    {
        $this->faqRepository = $faqRepository;
    }

    /**
     * @param AbstractDTO $dto
     * @return self
     */
    public function setDto(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    /**
     * @return self
     */
    final public function execute(): self
    {
        $this->content = $this->faqRepository->getBySlugHost($this->dto->getSlug());

        return $this;
    }

    /**
     * @return array|null
     */
    final public function getContent(): ?Collection
    {
        return $this->content;
    }
}

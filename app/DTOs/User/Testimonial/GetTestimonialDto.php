<?php

namespace App\DTOs\User\Testimonial;

use App\DTOs\Common\AbstractDTO;

class GetTestimonialDto extends AbstractDTO
{
    protected ?int $activation;

    /**
     * @return int|null
     */
    public function getActivation(): ?int
    {
        return $this->activation;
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
        $this->activation = getIfSet($data, 'activation');
        return true;
    }
}

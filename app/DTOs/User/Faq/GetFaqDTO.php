<?php

namespace App\DTOs\User\Faq;

use App\DTOs\Common\AbstractDTO;

class GetFaqDTO extends AbstractDTO
{
    private string $slug;

    /**
     * @return string
     */
    final public function getSlug(): string
    {
        return $this->slug;
    }

    final protected function map(array $data): bool
    {
        $this->slug = $data['slug'];
        return true;
    }

    /**
     * @return array
     */
    final public function toArray(): array
    {
        return [
            'slug' => $this->slug,
        ];
    }
}

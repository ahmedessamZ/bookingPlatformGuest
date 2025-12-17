<?php

namespace App\DTOs\User\Profile;

use App\DTOs\Common\AbstractDTO;

class HostLanguageDTO extends AbstractDTO
{
    protected ?string $proficiency_level;
    protected ?string $language_name_en;
    protected ?string $language_name_ar;

    protected function map(array $data): bool
    {
        $this->proficiency_level = $data['proficiency_level'] ?? null;
        $this->language_name_en = $data['language_name_en'] ?? null;
        $this->language_name_ar = $data['language_name_ar'] ?? null;

        return true;
    }

    public  function getProficiencyLevel(): ?string
    {
        return $this->proficiency_level;
    }

    public  function getLanguageNameEn(): ?string
    {
        return $this->language_name_en;
    }

    public  function getLanguageNameAr(): ?string
    {
        return $this->language_name_ar;
    }
}

<?php

namespace App\DTOs\Host\Profile;

use App\DTOs\Common\AbstractDTO;
use Illuminate\Http\UploadedFile;

class UpdateProfileDTO extends AbstractDTO
{
    protected ?string $first_name;
    protected ?string $last_name;
    protected ?string $about_ar;
    protected ?string $about_en;
    protected ?string $city_id;
    protected ?int $english_level;
    protected ?int $gender_id;

    protected function map(array $data): bool
    {
        $this->first_name = getIfSet($data, "first_name");
        $this->last_name = getIfSet($data, "last_name");
        $this->about_en = getIfSet($data, "about_en");
        $this->about_ar = getIfSet($data, "about_ar");
        $this->city_id = getIfSet($data, "city_id");
        $this->english_level = getIfSet($data, "english_level");
        $this->gender_id = getIfSet($data, "gender_id");
        return true;
    }

    public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    public function getLastName(): ?string
    {
        return $this->last_name;
    }

    public function getAboutEn(): ?string
    {
        return $this->about_en;
    }

    public function getAboutAr(): ?string
    {
        return $this->about_ar;
    }

    public function getCityId(): ?string
    {
        return $this->city_id;
    }

    public function getGenderId(): ?int
    {
        return $this->gender_id;
    }

    public function getEnglishLevel(): ?int
    {
        return $this->english_level;
    }
}

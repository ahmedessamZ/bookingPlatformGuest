<?php

namespace App\DTOs\User\Profile;

use App\DTOs\Common\AbstractDTO;
use Illuminate\Http\UploadedFile;

class UpdateProfileDTO extends AbstractDTO
{
    protected ?string $first_name;
    protected ?string $last_name;
    protected ?string $gender_id;
    protected ?string $country_id;
    protected ?string $image_url = null;
    protected ?UploadedFile $image = null;
    protected ?string $preferred_language;
    protected ?string $city_id;
    protected ?string $about_you_en;
    protected ?string $about_you_ar;

    protected function map(array $data): bool
    {
        $this->first_name = getIfSet($data, "first_name");
        $this->last_name = getIfSet($data, "last_name");
        $this->gender_id = getIfSet($data, "gender_id");
        $this->country_id = getIfSet($data, "country_id");
        $this->preferred_language = getIfSet($data, "preferred_language");
        $this->city_id = getIfSet($data, "city_id");
        $this->about_you_en = getIfSet($data, "about_you");
        $this->about_you_ar = getIfSet($data, "about_you_ar");

        if (isset($data['image'])) {
            if ($data['image'] instanceof UploadedFile) {
                $this->image = $data['image'];
            } else
                $this->image_url = $data['image'];
        }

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


    public function getGenderId(): ?string
    {
        return $this->gender_id;
    }

    public function getCountryId(): ?string
    {
        return $this->country_id;
    }

    public function getImage(): ?UploadedFile
    {
        return $this->image;
    }

    /**
     * @return string|null
     */
    public function getCityId(): ?string
    {
        return $this->city_id;
    }

    public function getPreferredLanguage(): ?string
    {
        return $this->preferred_language;
    }

    public function getAboutYouEn(): ?string
    {
        return $this->about_you_en;
    }

    public function getAboutYouAr(): ?string
    {
        return $this->about_you_ar;
    }

    public function getImageUrl(): ?string
    {
        return $this->image_url;
    }
}

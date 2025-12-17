<?php

namespace App\DTOs\User\Auth;

use App\DTOs\Common\AbstractDTO;

class CompleteSocialUserDTO extends AbstractDTO
{
    protected ?string $first_name;
    protected ?string $last_name;
    protected ?string $gender_id;
    protected ?string $country_id;
    protected ?array $phone;
    protected ?string $code;
    protected ?string $number;
    protected ?string $user_type;
    protected ?string $social_id;
    protected ?string $social_type;
    protected ?string $about_you_en;
    protected ?string $about_you_ar;

    protected function map(array $data): bool
    {
        $this->first_name = getIfSet($data,'first_name');
        $this->last_name = getIfSet($data,'last_name');
        $this->gender_id = getIfSet($data,'gender_id');
        $this->country_id = getIfSet($data,'country_id');
        $this->phone = isset($data['phone']) ? explode('-', $data['phone']) : [];
        $this->user_type = getIfSet($data,'user_type');
        $this->social_id = getIfSet($data,'social_id');
        $this->social_type = getIfSet($data,'social_type');
        $this->about_you_en = getIfSet($data, "about_you");
        $this->about_you_ar = getIfSet($data, "about_you_ar");
        return true;
    }

    public function getNumber(): ?string
    {
        return $this->number = $this->phone[1];
    }

    public function getCountryCode(): ?string
    {
        return $this->code = $this->phone[0];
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

    public function getCountryId(): string
    {
        return $this->country_id;
    }

    public function getUserType(): ?string
    {
        return $this->user_type;
    }

    public function getSocialId(): string
    {
        return $this->social_id;
    }

    public function getSocialType(): string
    {
        return $this->social_type;
    }

    public function getAboutYouEn(): ?string
    {
        return $this->about_you_en;
    }

    public function getAboutYouAr(): ?string
    {
        return $this->about_you_ar;
    }

}

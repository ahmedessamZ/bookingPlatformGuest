<?php

namespace App\DTOs\Host\Auth;

use App\DTOs\Common\AbstractDTO;

class StoreHostDTO extends AbstractDTO
{
    protected ?string $first_name;
    protected ?string $last_name;
    protected ?string $email;
    protected ?string $gender_id;
    protected ?string $city_id;
    protected ?string $proficiency_level;
    protected ?array $phone;
    protected ?string $code;
    protected ?string $number;
    protected ?string $password;

    public function getNumber(): ?string
    {
        return $this->number = !empty($this->phone) ? $this->phone[1] : null;
    }

    public function getCountryCode(): ?string
    {
        return $this->code = !empty($this->phone) ? $this->phone[0] : null;
    }

    public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    public function getLastName(): ?string
    {
        return $this->last_name;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getGenderId(): ?string
    {
        return $this->gender_id;
    }

    public function getCityId(): ?string
    {
        return $this->city_id;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function getEnglishLevel(): ?string
    {
        return $this->proficiency_level;
    }

    protected function map(array $data): bool
    {
        $this->first_name = getIfSet($data, 'first_name');
        $this->last_name = getIfSet($data, 'last_name');
        $this->email = getIfSet($data, 'email');
        $this->gender_id = getIfSet($data, 'gender_id');
        $this->city_id = getIfSet($data, 'city_id');
        $this->phone = isset($data['phone']) ? explode('-', $data['phone']) : [];
        $this->password = getIfSet($data, 'password');
        $this->proficiency_level = getIfSet($data, 'proficiency_level');

        return true;
    }

}

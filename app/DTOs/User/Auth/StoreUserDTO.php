<?php

namespace App\DTOs\User\Auth;

use App\DTOs\Common\AbstractDTO;

class StoreUserDTO extends AbstractDTO
{
    protected ?string $first_name;
    protected ?string $last_name;
    protected ?string $email;
    protected ?string $gender_id;
    protected ?string $country_id;
    protected ?array $phone;
    protected ?string $code;
    protected ?string $number;
    protected ?string $password;
    protected ?string $guest_type;

    protected function map(array $data): bool
    {
        $this->first_name = getIfSet($data,'first_name');
        $this->last_name = getIfSet($data,'last_name');
        $this->email = getIfSet($data,'email');
        $this->gender_id = getIfSet($data,'gender_id');
        $this->country_id = getIfSet($data,'country_id');
        $this->phone = isset($data['phone']) ? explode('-', $data['phone']) : [];
        $this->password = getIfSet($data,'password');
        $this->guest_type = getIfSet($data,'user_type');

        return true;
    }

    public function getNumber(): ?string
    {
        return $this->number =  !empty($this->phone) ? $this->phone[1] : null;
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

    public function getCountryId(): ?string
    {
        return $this->country_id;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function getGuestType(): ?string
    {
        return $this->guest_type;
    }
}

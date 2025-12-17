<?php

namespace App\DTOs\User\B2b;

use App\DTOs\Common\AbstractDTO;

class StoreB2bRequestDTO extends AbstractDTO
{
    private string $requestType;
    private string $requestSlug;
    private string $fullName;
    private string $email;
    private string $number;
    private string $date;
    private ?string $requirements;

    public function getRequestType(): string
    {
        return $this->requestType;
    }

    public function getRequestSlug(): string
    {
        return $this->requestSlug;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getNumber(): string
    {
        return $this->number;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getRequirements(): ?string
    {
        return $this->requirements;
    }
    
    protected function map(array $data): bool
    {
        $this->requestType = $data['requestType'] ?? '';
        $this->requestSlug = $data['requestSlug'] ?? '';
        $this->fullName = $data['fullName'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->number = $data['number'] ?? '';
        $this->date = $data['date'] ?? '';
        $this->requirements = $data['requirements'] ?? null;
        
        return !empty($this->requestType) && 
            !empty($this->requestSlug) && 
            !empty($this->fullName) && 
            !empty($this->email) && 
            !empty($this->number) && 
            !empty($this->date);
    }
}
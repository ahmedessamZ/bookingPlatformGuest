<?php

namespace App\DTOs\Host\ContactUs;

use App\DTOs\Common\AbstractDTO;
use App\Enum\AppTypes;
use App\Enum\ContactUsAppType;

class StoreContactUsDTO extends AbstractDTO
{
    protected ?string $first_name;
    protected ?string $name;
    protected string $email;
    protected string $subject;
    protected ?string $body;
    protected ?string $request_type;
    protected ?int $from_app;


    function getFirstName(): ?string
    {
        return $this->first_name;
    }

    function getName(): ?string
    {
        return $this->name;
    }

    function getEmail(): ?string
    {
        return $this->email;
    }

    function getSubject(): ?string
    {
        return $this->subject;
    }

    function getBody(): ?string
    {
        return $this->body;
    }

    public function getFromApp(): ?int
    {
        return $this->from_app;
    }

    function getRequestType(): ?int
    {
        switch ($this->request_type) {
            case ContactUsAppType::INDIVIDUAL->value:
                return ContactUsAppType::INDIVIDUAL->value;
            case ContactUsAppType::COMPANY->value:
                return ContactUsAppType::COMPANY->value;
            default:
                return null;
        };
    }

    protected function map(array $data): bool
    {
        $this->name = $data['name'] ?? null;
        $this->first_name = $data['first_name'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->subject = $data['subject'] ?? null;
        $this->body = $data['message'] ?? null;
        $this->request_type = $data['app_type'] ?? null;
        $this->from_app = AppTypes::PROVIDER_APP->value;
        return true;
    }
}

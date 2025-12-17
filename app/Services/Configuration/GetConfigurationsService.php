<?php

namespace App\Services\Configuration;


use App\Enum\AppTypes;
use App\Enum\PlatformTypes;
use App\Repositories\ConfigurationRepository;
use App\DTOs\Common\AbstractDTO;

class GetConfigurationsService
{
    public ConfigurationRepository $configurationRepository;
    private AbstractDTO $dto;
    private ?bool $has_update= false;
    private ?string $min_version="";

    private ?string $phone = null;

    private ?string $email = null;
    private ?string $whatsapp = null;
    private array $address = [];

    /**
     * GetAdminsService constructor
     * @param ConfigurationRepository $configurationRepository
     */
    public function __construct(
        ConfigurationRepository $configurationRepository
    )
    {
        $this->configurationRepository = $configurationRepository;
    }

    /**
     * @param AbstractDTO $dto
     * @return self
     */
    public function setDto(AbstractDTO $dto): self
    {
        $this->dto = $dto;
        return $this;
    }

    /**
     * @return self
     */
    final public function getForceUpdate(): self
    {
        $version = '0.0.1';

        if ($this->dto->getPlatform() == PlatformTypes::IOS->value && $this->dto->getType() == AppTypes::USER_APP->value) {
            $version = $this->configurationRepository->getKey("user_ios_min_version") ?? $version;
        }

        if ($this->dto->getPlatform() == PlatformTypes::ANDROID->value  && $this->dto->getType() == AppTypes::USER_APP->value) {
            $version = $this->configurationRepository->getKey("user_android_min_version") ?? $version;
        }

        if ($this->dto->getPlatform() == PlatformTypes::IOS->value && $this->dto->getType() == AppTypes::PROVIDER_APP->value) {
            $version = $this->configurationRepository->getKey("host_ios_min_version") ?? $version;
        }

        if ($this->dto->getPlatform() == PlatformTypes::ANDROID->value  && $this->dto->getType() == AppTypes::PROVIDER_APP->value) {
            $version = $this->configurationRepository->getKey("host_android_min_version") ?? $version;
        }

        $this->has_update = $version > $this->dto->getVersion();
        $this->min_version = $version;

        return $this;
    }

    final public function getContactInfo($contact): self
    {
        if ($contact == 'phone') {
            $phone = $this->configurationRepository->getKey("contact_number") ?? "";
            $this->phone = $phone;

        }

        if ($contact == 'email') {
            $email = $this->configurationRepository->getKey("contact_email") ?? "";
            $this->email = $email;

        }

        if ($contact == 'address') {
            $location = $this->configurationRepository->getKey("location");
            $latitude = explode(",", $location)[0] ?? "39.125890";
            $longitude = explode(",", $location)[1] ?? "21.668720";
            $this->address = [
                'latitude' => (float) $latitude,
                'longitude' => (float) $longitude
            ];
        }


        if ($contact == 'whatsapp_number') {
            $whatsapp = $this->configurationRepository->getKey("whatsapp_number") ?? "";
            $this->whatsapp = $whatsapp;
        }

        return $this;
    }

    /**
     * @return bool|null
     */
    final public function hasUpdate(): ?bool
    {
        return $this->has_update;
    }

    final public function minVersion(): ?string
    {
        return $this->min_version;
    }

    final public function getPhone(): ?string
    {
        return $this->phone;
    }

    final public function getEmail(): ?string
    {
        return $this->email;
    }


    final public function getAddress(): ?array
    {
        return $this->address;
    }

    final public function getWhatsapp(): ?string
    {
        return $this->whatsapp;
    }

    final public function getRegistrationLinks(): array
    {
        return [
            "link"    => env("HOST_WEBSITE", "https://host.Booking.com") . "/register",
            "success" => env("HOST_WEBSITE", "https://host.Booking.com") . "/login?host=true",
        ];
    }
}

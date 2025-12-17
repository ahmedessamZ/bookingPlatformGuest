<?php

namespace App\DTOs\User\Booking;

use App\DTOs\Common\AbstractDTO;

class ApplyPromoCodeDto extends AbstractDTO
{

    protected string $experience_id;
    protected int $type;
    protected array $dates;
    protected ?string $time;
    protected array $guests;
    protected ?array $extra_services;
    protected ?string $notes_for_host;
    protected ?string $promo_code;
    protected ?string $currency;

    /**
     * Convert DTO to array representation
     *
     * @return array
     */
    final public function toArray(): array
    {
        return [
            'experience_id' => $this->experience_id,
            'type' => $this->type,
            'dates' => $this->dates,
            'time' => $this->time,
            'guests' => $this->guests,
            'extra_services' => $this->extra_services,
            'notes_for_host' => $this->notes_for_host,
            'promo_code' => $this->promo_code,
            "currency" => $this->currency
        ];
    }

    /**
     * @return string
     */
    public function getExperienceId(): string
    {
        return $this->experience_id;
    }

    /**
     * @return int
     */
    public function getType(): int
    {
        return $this->type;
    }

    /**
     * @return array
     */
    public function getDates(): array
    {
        return $this->dates;
    }

    /**
     * @return string|null
     */
    public function getTime(): ?string
    {
        return $this->time;
    }

    /**
     * @return array
     */
    public function getGuests(): array
    {
        return $this->guests;
    }

    /**
     * Get Male Guests Count
     *
     * @return int
     */
    public function getMaleGuestsCount(): int
    {
        return  isset($this->guests['males']) ? $this->guests['males'] : 0;
    }

    /**
     * @return array
     */
    public function getExtraServices(): array
    {
        return $this->extra_services;
    }

    /**
     * @return string|null
     */
    public function getNotesForHost(): ?string
    {
        return $this->notes_for_host;
    }

    /**
     * @return string|null
     */
    public function getPromoCode(): ?string
    {
        return $this->promo_code;
    }

    /**
     * Get Total Guests Count
     *
     * @return int
     */
    public function getTotalGuestsCount(): int
    {
        return $this->getMaleGuestsCount() + $this->getFemaleGuestsCount() + $this->getChildrenGuestsCount();
    }

    /**
     * Get Female Guests Count
     *
     * @return int
     */
    public function getFemaleGuestsCount(): int
    {
        return isset($this->guests['females']) ? $this->guests['females'] : 0;
    }

    /**
     * Get Children Guests Count
     *
     * @return int
     */
    public function getChildrenGuestsCount(): int
    {
        return isset($this->guests['children']) ? $this->guests['children'] : 0;
    }

    /**
     * Map input data to DTO properties
     *
     * @param array $data
     * @return bool
     */
    final protected function map(array $data): bool
    {
        $this->experience_id = $data['experience_id'];
        $this->type = $data['type'];
        $this->dates = $data['dates'];
        $this->time = getIfSet($data, 'time');
        $this->guests = $data['guests'];
        $this->extra_services = getIfSet($data, 'extra_services', []);
        $this->notes_for_host = getIfSet($data, 'notes_for_host');
        $this->promo_code = getIfSet($data, 'promo_code');
        $this->currency = getIfSet($data, 'currency');
        return true;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }
}

<?php

namespace App\DTOs\User\Booking;

use Carbon\Carbon;
use App\DTOs\Common\AbstractDTO;

class GetBookingDatesDto extends AbstractDTO
{

    protected ?string $start_date;
    protected ?string $end_date;
    protected ?bool $available_days;
    protected string $experience_id;
    protected ?int $type;

    /**
     * @return array
     */
    final public function toArray(): array
    {
        return [];
    }

    /**
     * @return string|null
     */
    public function getStartDate(): ?string
    {
        return $this->start_date;
    }

    /**
     * @return string|null
     */
    public function getEndDate(): ?string
    {
        return $this->end_date;
    }

    /**
     * @return bool|null
     */
    public function getAvailableDays(): ?bool
    {
        return $this->available_days;
    }

    /**
     * @return bool|null
     */
    public function getExperienceId(): string
    {
        return $this->experience_id;
    }

    /**
     * @return ?int
     */
    public function getType(): ?int
    {
        return $this->type;
    }

    final protected function map(array $data): bool
    {
        $this->start_date = getIfSet($data, 'start_date', Carbon::now()->startOfMonth()->toDateString());
        $this->end_date = getIfSet($data, 'end_date', Carbon::now()->endOfMonth()->toDateString());
        $this->available_days = getIfSet($data, 'available_days', true);
        $this->experience_id = $data['experience_id'];
        $this->type = $data['type'] ?? null;
        return true;
    }


}

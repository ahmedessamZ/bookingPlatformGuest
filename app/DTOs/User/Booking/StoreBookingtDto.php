<?php

namespace App\DTOs\User\Booking;

use App\DTOs\Common\AbstractDTO;
use Illuminate\Support\Str;

class StoreBookingtDto extends AbstractDTO
{
    protected string $experience_id;
    protected int $type;
    protected array $dates;
    protected ?string $time;
    protected array $guests;
    protected array $extra_services;
    protected ?string $notes_for_host;
    protected ?string $promo_code;
    protected ?string $booked_time_slot;
    protected bool $switch_special_booking;
    protected string $deviceId;
    protected string $bookingRef;
    protected ?string $user_id = null;
    protected bool $created_by_admin = false;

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
     * @return string|null
     */
    public function getBookedTimeSlot(): ?string
    {
        return $this->booked_time_slot;
    }

    public function getTotalGuestsCount(): int
    {
        return $this->getMaleGuestsCount() +
            $this->getFemaleGuestsCount() +
            $this->getChildrenGuestsCount();
    }

    public function getMaleGuestsCount(): int
    {
        return $this->guests['males'] ?? 0;
    }

    public function getFemaleGuestsCount(): int
    {
        return $this->guests['females'] ?? 0;
    }

    public function getChildrenGuestsCount(): int
    {
        return $this->guests['children'] ?? 0;
    }

    public function getDeviceId(): string
    {
        return $this->deviceId;
    }

    public function getBookingRef(): string
    {
        return Str::random(20);
    }

    /**
     * @return bool
     */
    public function isSwitchSpecialBooking(): bool
    {
        return $this->switch_special_booking;
    }

    /**
     * Get admin user ID for admin bookings
     */
    public function getAdminUserId(): ?string
    {
        return $this->user_id;
    }

    /**
     * Check if this is an admin booking
     */
    public function isCreatedByAdmin(): bool
    {
        return $this->created_by_admin;
    }

    public function toArray(): array
    {
        return [];
    }

    protected function map(array $data): bool
    {

        $this->experience_id = $data['experience_id'];
        $this->type = $data['type'];
        $this->dates = $data['dates'];
        $this->time = getIfSet($data, 'time');
        $this->switch_special_booking = (bool) getIfSet($data, 'time');

        $this->guests = [
            'males' => isset($data['guests']['males']) ? $data['guests']['males'] : 0,
            'females' => isset($data['guests']['females']) ? $data['guests']['females'] : 0,
            'children' => isset($data['guests']['children']) ? $data['guests']['children'] : 0,
        ];

        $this->extra_services = getIfSet($data, 'extra_services', []);
        $this->notes_for_host = getIfSet($data, 'notes_for_host');
        $this->promo_code = getIfSet($data, 'promo_code');
        $this->booked_time_slot = getIfSet($data, 'selected_time_slot');

        $this->deviceId = $data["device_id"];
        
        $this->created_by_admin = $data['created_by_admin'] ?? false;
        $this->user_id = $data['user_id'] ?? null;

        return true;
    }
}

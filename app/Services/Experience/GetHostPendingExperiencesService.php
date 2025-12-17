<?php

namespace App\Services\Experience;


use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\DTOs\Common\AbstractDTO;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class GetHostPendingExperiencesService
{
    private Model $user;
    const HOME_LIMIT= 5;
    private BookingRepositoryInterface $bookingRepository;

    public function __construct(BookingRepositoryInterface $bookingRepository)
    {
        $this->bookingRepository = $bookingRepository;
    }

    /**
     * @param Model $user
     * @return self
     */
    public function setUser(Model $user): self
    {
        $this->user = $user;
        return $this;
    }


    public function execute()
    {
        return $this->bookingRepository->getHostPendingBookings($this->user->id, self::HOME_LIMIT);
    }

}

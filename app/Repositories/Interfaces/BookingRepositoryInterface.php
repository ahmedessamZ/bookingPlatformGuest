<?php

namespace App\Repositories\Interfaces;

interface BookingRepositoryInterface extends RepositoryInterface
{
    /**
     * @param int $app_type
     * @return mixed
     */
    public function get_bookings($request);

    public function get_user_bookings();
    public function getBookingApproved($booking);

    public function findWithRate($userId, $id);
    public function findWithRateByHostId($hostId, $id);
    public function getUserBookingHistory($user_id, $filters);
    public function getHostBookingList($hostId, $filters);
    public function checkUserBookingExists($user_id, $booking_id);
    public function getBookingByRef($ref);
    public function getBookedDates($experienceId, $startDate, $endDate, $isGroupBookingEnabled = false, $maxGuests = null);

    public function getHostBookingStatistics($user_id);
    public function getHostPendingBookings(?string $user_id, int $limit);
    public function approve(?string $booking_id, string $user_id);


    }

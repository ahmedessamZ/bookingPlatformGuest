<?php

namespace App\Listeners;


use App\Events\AfterPayBooking;
use App\Events\AfterRejectBooking;
use App\Models\Admin;
use App\Notifications\Booking\AdminAllBookingNotification;
use App\Notifications\Booking\FirebaseBookingPaymentNotification;
use App\Notifications\Booking\FirebaseNotifyHostAfterBookingRejectedNotification;
use App\Notifications\Booking\FirebaseRejectBookExperienceNotification;
use App\Notifications\Booking\GuestBookingRejectedNotification;
use App\Notifications\Booking\HostBookExperienceNotification;
use App\Notifications\Booking\HostBookingRejectedNotification;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAfterRejectedNotificationListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(AfterRejectBooking $event)
    {
        $booking = $event->booking;
        $host = $booking->experience->user;
        $user = $booking->user;
        $admin = Admin::where("email", env('NOTIFICATION_ADMIN'))->first();

        try {
            if ($admin) {
                $admin->notify(new AdminAllBookingNotification($booking, 'reject_booking'));
            }
        }catch (Exception $exception) {
            Log::error('AdminAllBookingNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $user->notify(new FirebaseRejectBookExperienceNotification($booking));
        }catch (Exception $exception) {
            Log::error('FirebaseRejectBookExperienceNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $user->notify(new GuestBookingRejectedNotification($booking));
        } catch (Exception $e) {
            Log::error('GuestBookingRejectedNotification ERROR: ' . $e->getMessage(), ['exception' => $e]);
        }

        try {
            $host->notify(new HostBookingRejectedNotification($booking));
        }catch (Exception $exception) {
            Log::error('HostBookExperienceNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $host->notify(new FirebaseNotifyHostAfterBookingRejectedNotification($booking));
        } catch (Exception $e) {
            Log::error('FirebaseGuestBookExperienceNotification ERROR: ' . $e->getMessage(), ['exception' => $e]);
        }
    }
}

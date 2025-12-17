<?php

namespace App\Listeners;


use App\Events\AfterApproveBooking;
use App\Events\AfterPayBooking;
use App\Models\Admin;
use App\Notifications\Booking\AdminAllBookingNotification;
use App\Notifications\Booking\FirebaseBookingPaymentNotification;
use App\Notifications\Booking\FirebaseHostBookingAcceptedNotification;
use App\Notifications\Booking\FirebaseNotifyHostAfterBookingAcceptedNotification;
use App\Notifications\Booking\GuestBookingAcceptedNotification;
use App\Notifications\Booking\HostBookExperienceNotification;
use App\Notifications\Booking\HostBookingAcceptedNotification;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAfterApprovedNotificationListener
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
    public function handle(AfterApproveBooking $event)
    {
        $booking = $event->booking;
        $host = $booking->experience->user;
        $user = $booking->user;
        $admin = Admin::where("email", env('NOTIFICATION_ADMIN'))->first();

        try {
            if ($admin) {
                $admin->notify(new AdminAllBookingNotification($booking, 'accept_booking'));
            }
        }catch (Exception $exception) {
            Log::error('AdminAllBookingNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $user->notify(new FirebaseHostBookingAcceptedNotification($booking));
        }catch (Exception $exception) {
            Log::error('GuestBookExperienceNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $host->notify(new HostBookingAcceptedNotification($booking));
        }catch (Exception $exception) {
            Log::error('HostBookingAcceptedNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $user->notify(new GuestBookingAcceptedNotification($booking));
        }catch (Exception $exception) {
            Log::error('GuestBookingAcceptedNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $host->notify(new FirebaseNotifyHostAfterBookingAcceptedNotification($booking));
        } catch (Exception $e) {
            Log::error('FirebaseGuestBookExperienceNotification ERROR: ' . $e->getMessage(), ['exception' => $e]);
        }
    }
}

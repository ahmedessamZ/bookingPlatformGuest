<?php

namespace App\Listeners;


use App\Events\AfterCancelByHostBooking;
use App\Events\AfterPayBooking;
use App\Events\AfterRejectBooking;
use App\Mails\Booking\GuestBookingAccepted;
use App\Models\Admin;
use App\Notifications\Booking\AdminAllBookingNotification;
use App\Notifications\Booking\FirebaseBookingPaymentNotification;
use App\Notifications\Booking\FirebaseCancelBookExperienceNotification;
use App\Notifications\Booking\FirebaseCancelByHostBookExperienceNotification;
use App\Notifications\Booking\FirebaseNotifyHostAfterBookingRejectedNotification;
use App\Notifications\Booking\FirebaseRejectBookExperienceNotification;
use App\Notifications\Booking\GuestBookCancellationNotification;
use App\Notifications\Booking\HostBookCancellationNotification;
use App\Notifications\Booking\HostBookExperienceNotification;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAfterCancelledByHostNotificationListener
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
    public function handle(AfterCancelByHostBooking $event)
    {
        $booking = $event->booking;
        $host = $booking->experience->user;
        $user = $booking->user;
        $admin = Admin::where("email", env('NOTIFICATION_ADMIN'))->first();

        try {
            if ($admin) {
                $admin->notify(new AdminAllBookingNotification($booking, 'cancelled_booking'));
            }
        }catch (Exception $exception) {
            Log::error('AdminAllBookingNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $user->notify(new FirebaseCancelByHostBookExperienceNotification($booking));
        }catch (Exception $exception) {
            Log::error('FirebaseCancelByHostBookExperienceNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $host->notify(new HostBookCancellationNotification($booking, 'host_accepted'));
        }catch (Exception $exception) {
            Log::error('HostBookExperienceNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $user->notify(new GuestBookCancellationNotification($booking, 'host_accepted'));
        }catch (Exception $exception) {
            Log::error('GuestBookingAccepted ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $host->notify(new FirebaseCancelBookExperienceNotification($booking));
        } catch (Exception $e) {
            Log::error('FirebaseGuestBookExperienceNotification ERROR: ' . $e->getMessage(), ['exception' => $e]);
        }
    }
}

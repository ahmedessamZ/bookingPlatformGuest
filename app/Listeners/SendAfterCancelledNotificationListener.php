<?php

namespace App\Listeners;


use App\Events\AfterCancelBooking;
use App\Events\AfterPayBooking;
use App\Models\Admin;
use App\Notifications\Booking\AdminAllBookingNotification;
use App\Notifications\Booking\FirebaseBookingPaymentNotification;
use App\Notifications\Booking\FirebaseCancelBookExperienceNotification;
use App\Notifications\Booking\FirebaseNotifyHostAfterBookingAcceptedNotification;
use App\Notifications\Booking\FirebaseNotifyHostAfterBookingCancelledNotification;
use App\Notifications\Booking\GuestBookCancellationNotification;
use App\Notifications\Booking\HostBookCancellationNotification;
use Illuminate\Support\Facades\Log;
use \Exception;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAfterCancelledNotificationListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {

    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(AfterCancelBooking $event)
    {
        $booking = $event->booking;
        $host = $booking->experience->user;
        $user = $booking->user;
        $cancellation_type = $event->cancellation_type;
        $admin = Admin::where("email", env('NOTIFICATION_ADMIN'))->first();

        try {
            if ($admin) {
                $admin->notify(new AdminAllBookingNotification($booking, 'cancelled_booking'));
            }
        }catch (Exception $exception) {
            Log::error('AdminAllBookingNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

//        try {
//            $user->notify(new FirebaseCancelBookExperienceNotification($booking));
//        }catch (Exception $exception) {
//            Log::error('FirebaseCancelBookExperienceNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
//        }

        try {
            $host->notify(new HostBookCancellationNotification($booking, $cancellation_type));
        }catch (Exception $exception) {
            Log::error('HostBookCancellationNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $user->notify(new GuestBookCancellationNotification($booking, $cancellation_type));
        }catch (Exception $exception) {
            Log::error('GuestBookingAccepted ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $host->notify(new FirebaseNotifyHostAfterBookingCancelledNotification($booking));
        } catch (Exception $e) {
            Log::error('FirebaseNotifyHostAfterBookingAcceptedNotification ERROR: ' . $e->getMessage(), ['exception' => $e]);
        }
    }
}

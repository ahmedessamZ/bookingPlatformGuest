<?php

namespace App\Listeners;


use App\Events\AfterAutoCancelBooking;
use App\Models\Admin;
use App\Notifications\Booking\AdminAllBookingNotification;
use App\Notifications\Booking\BookingAutoCancellationNotification;
use App\Notifications\Booking\FirebaseCancelBookExperienceNotification;
use App\Notifications\Booking\FirebaseCancelByHostBookExperienceNotification;
use App\Notifications\Booking\FirebaseNotifyHostAfterBookingAutoCancelledNotification;
use App\Notifications\Booking\GuestBookCancellationNotification;
use Illuminate\Support\Facades\Log;
use \Exception;

class SendAfterAutoCancelledNotificationListener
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
    public function handle(AfterAutoCancelBooking $event)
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
            $user->notify(new BookingAutoCancellationNotification($booking,'auto_cancel'));
        }catch (Exception $exception) {
            Log::error('BookingAutoCancellationNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $host->notify(new FirebaseNotifyHostAfterBookingAutoCancelledNotification($booking));
        } catch (Exception $e) {
            Log::error('FirebaseNotifyHostAfterBookingAcceptedNotification ERROR: ' . $e->getMessage(), ['exception' => $e]);
        }

        try {
            $user->notify(new FirebaseCancelByHostBookExperienceNotification($booking));
        }catch (Exception $exception) {
            Log::error('FirebaseCancelByHostBookExperienceNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }
    }
}

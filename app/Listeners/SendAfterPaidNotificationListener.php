<?php

namespace App\Listeners;


use App\Events\AfterPayBooking;
use App\Models\Admin;
use App\Notifications\Booking\AdminAllBookingNotification;
use App\Notifications\Booking\FirebaseBookingPaymentNotification;
use App\Notifications\Booking\FirebaseNotifyHostAfterBookingPaidNotification;
use App\Notifications\Booking\GuestBookExperienceNotification;
use App\Notifications\Booking\HostBookExperienceNotification;
use Illuminate\Support\Facades\Log;
use Exception;
use App\Notifications\Booking\BookingPaymentNotification;
use App\Enum\UserType;

class SendAfterPaidNotificationListener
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
    public function handle(AfterPayBooking $event)
    {
        $booking = $event->booking;
        $host = $booking->experience->user;
        $user = $booking->user;
        $admin = Admin::where("email", env('NOTIFICATION_ADMIN'))->first();

        if($user->type == UserType::COMPANY->value) {
            try {
                if ($admin) {
                    $admin->notify(new AdminAllBookingNotification($booking, 'paid_booking'));
                }
            }catch (Exception $exception) {
                Log::error('AdminAllBookingNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
            }

            try {
                $user->notify(new BookingPaymentNotification($booking, 'guest'));
            }catch (Exception $exception) {
                Log::error(' ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
            }

            try {
                $host->notify(new BookingPaymentNotification($booking, 'host'));
            }catch (Exception $exception) {
                Log::error(' ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
            }

        }else {
            try {
                if ($admin) {
                    $admin->notify(new AdminAllBookingNotification($booking, 'new_booking'));
                }
            }catch (Exception $exception) {
                Log::error('AdminAllBookingNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
            }

            try {
                $user->notify(new GuestBookExperienceNotification($booking));
            }catch (Exception $exception) {
                Log::error('GuestBookExperienceNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
            }

            try {
                $host->notify(new HostBookExperienceNotification($booking));
            }catch (Exception $exception) {
                Log::error('HostBookExperienceNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
            }
        }

        try {
            $host->notify(new FirebaseNotifyHostAfterBookingPaidNotification($booking));
        }catch (Exception $exception) {
            Log::error('FirebaseNotifyHostAfterBookingPaidNotification ERROR: ' . $exception->getMessage(), ['exception' => $exception]);
        }

        try {
            $user->notify(new FirebaseBookingPaymentNotification($booking));
        } catch (Exception $e) {
            Log::error('FirebaseGuestBookExperienceNotification ERROR: ' . $e->getMessage(), ['exception' => $e]);
        }
    }
}

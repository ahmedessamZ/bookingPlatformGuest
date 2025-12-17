<?php

namespace App\Console\Commands;

use App\Classes\Payment\DTOs\RefundDTO;
use App\Classes\Payment\PaymentInterface;
use App\Enum\RefundTypes;
use App\Enum\UserType;
use App\Events\AfterAutoCancelBooking;
use App\Events\AfterCancelBooking;
use App\Exceptions\RefundException;
use App\Models\Booking;
use App\Notifications\Booking\BookingAutoCancellationNotification;
use App\Services\Booking\RejectBookingService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Exception;

class BookingsAutoCancel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:auto-cancel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically cancel paid bookings that have not been approved for more than 12 hours';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        $bookings = Booking::query()
            ->where('status', 'paid')
            ->where('auto_cancellation_reminder_sent' , true)
            ->where('created_by_admin', 0)
            ->where('created_at', '>' , Carbon::create(2024, 12, 1))
            ->where('created_at', '<', Carbon::now()->subHours(12))
            ->whereHas('user', function ($query) {
                $query->whereIn('type', [UserType::USER->value, UserType::HOST->value]);
            })
            ->get();

        Log::info(__CLASS__, ["booking_ids" => $bookings->pluck("id")]);

        foreach ($bookings as $booking) {
            $order = $booking->order;
            $canceledNote = "Not Refund";
            if ($order?->fort_id){
                try {
                    $amount = $order->amount;
                    $refundDto = (new RefundDTO([]))->setBookingData($booking)->setAmount($amount);

                    Log::info("[RejectBookingService] Processing refund", [
                        'booking_id' => $booking->id,
                        'refund_amount' => $amount
                    ]);

                    $result = app(PaymentInterface::class)->refund($refundDto);
                    if (!$result->isSuccess()) {
                        Log::error("[RejectBookingService] Refund failed", [
                            'booking_id' => $booking->id,
                            'message' => $result->getMessage()
                        ]);
                        throw new RefundException($result->getMessage());
                    }

                    // Record the order for the refund
                    app(RejectBookingService::class)->addOrderRecord($booking, $result);

                    $canceledNote = "Refunded";
                } catch (Exception $e) {
                    Log::error('Error In refund in clone job: ' . $e->getMessage(), ['exception' => $e]);
                    $canceledNote = "Refund Error (".$e->getMessage().")";
                }
            }

            $booking->update([
                'status' => 'cancel',
                'cancelled_by' => 'system',
                "cancelled_note"    => $canceledNote
            ]);

            try {
                AfterAutoCancelBooking::dispatch($booking);
            }catch (\Exception $exception) {
                Log::error($exception->getMessage(), $exception->getTrace());
            }
        }

    }
}

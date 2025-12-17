<?php

namespace App\Console\Commands;

use App\Enum\UserType;
use App\Models\Booking;
use App\Notifications\Booking\BookingAutoCancellationNotification;
use App\Notifications\Booking\FirebaseHostReminderNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class BookingCancellationReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:cancellation-reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminders for paid bookings and not approved 2 hours away from auto-cancellation.';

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
            ->where('auto_cancellation_reminder_sent', false)
            ->where('created_at', '>' , Carbon::create(2024, 12, 1))
            ->where('created_at', '<', Carbon::now()->subHours(8))
            ->whereHas('user', function ($query) {
                $query->whereIn('type', [UserType::USER->value, UserType::HOST->value]);
            })
            ->get();

        Log::info(__CLASS__, ["booking_ids" => $bookings->pluck("id")]);

        foreach ($bookings as $booking) {
            $booking->update([
                'auto_cancellation_reminder_sent' => true
            ]);
            $host = $booking->experience->user;
            try {
                $host->notify(new BookingAutoCancellationNotification($booking, 'auto_cancel_reminder'));
            }catch (\Exception $exception) {
                Log::error($exception->getMessage());
            }
            try {
                $host->notify(new FirebaseHostReminderNotification($booking));
            }catch (\Exception $exception) {
                Log::error($exception->getMessage());
            }
        }
    }
}

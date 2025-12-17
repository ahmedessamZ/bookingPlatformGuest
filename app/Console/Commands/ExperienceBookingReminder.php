<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Notifications\Booking\BookingReminderNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ExperienceBookingReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        // get upcoming paid bookings that have not had a reminder sent yet and are within the next 24 hours
        $bookings = Booking::query()
            ->join('booking_dates', 'bookings.id', '=', 'booking_dates.booking_id')
            ->whereIn('bookings.status', ['paid','accepted'])
            ->where('bookings.reminder_sent', false)
            ->whereBetween('booking_dates.booking_date', [Carbon::now()->format('Y-m-d'), Carbon::now()->addDay()->format('Y-m-d')])
            ->select('bookings.*', 'booking_dates.booking_date')
            ->get();

        Log::info(__CLASS__, ["booking_ids" => $bookings->pluck("id")]);

        foreach ($bookings as $booking) {
            try {
                $booking->user->notify(new BookingReminderNotification($booking,'guest'));
            }catch (\Exception $exception) {
                Log::error($exception->getMessage());
            }
            try {
                $booking->experience->user->notify(new BookingReminderNotification($booking,'host'));
            }catch (\Exception $exception) {
                Log::error($exception->getMessage());
            }

            $booking->update(['reminder_sent' => true]);
        }

    }
}

<?php

namespace App\Console\Commands;

use App\Enum\UserType;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class BookingsAutoDeleteForNew extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:auto-delete_for_new';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically delete bookings that have been new for more than 15 minutes.';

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
            ->where('status', 'new')
            ->where('created_at', '>' , Carbon::create(2024, 12, 1))
            ->where('created_at', '<', Carbon::now()->subMinutes(15))
            ->where('created_by_admin', 0)
            ->whereHas('user', function ($query) {
                $query->whereIn('type', [UserType::USER->value, UserType::HOST->value]);
            })
            ->get();

        Log::info(__CLASS__, ["booking_ids" => $bookings->pluck("id")]);

        foreach ($bookings as $booking) {
            $booking->delete();
        }

    }
}

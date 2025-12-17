<?php

namespace App\Console\Commands;

use App\Enum\UserType;
use App\Models\Booking;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class BookingsAutoCompleteForNew extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:auto-complete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically complete bookings';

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
        $paidBookings = Booking::query()
            ->where('status', 'accepted')
            ->where('created_at', '>' , Carbon::create(2024, 12, 1))
            ->whereHas('user', function ($query) {
                $query->whereIn('type', [UserType::USER->value,UserType::HOST->value] );
            })
            ->get();

        $acceptedBookings = Booking::query()
            ->whereIn('status', ['paid', 'accepted'])
            ->where('created_at', '>' , Carbon::create(2024, 12, 1))
            ->whereHas('user', function ($query) {
                $query->where('type', UserType::COMPANY->value);
            })
            ->get();


        $mergedBookings = $paidBookings->merge($acceptedBookings);


        $filteredBookings = $mergedBookings->filter(function ($booking) {
            $lastDate = $booking->getLastDate();
            return $lastDate && $lastDate->booking_date < Carbon::today()->format('Y-m-d');
        });

        Log::info(__CLASS__, ["booking_ids" => $filteredBookings->pluck("id")]);

        foreach ($filteredBookings as $booking) {
            $booking->update([
                'status' => 'completed',
            ]);
        }
    }
}

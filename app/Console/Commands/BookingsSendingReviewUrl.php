<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Notifications\Booking\BookingReviewNotification;
use App\Enum\BookingStatusEnum;

class BookingsSendingReviewUrl extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:auto-sending-review-url';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically bookings sending review url';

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
        $yesterday = now()->subHours(24);

        $completedBookings = Booking::query()
            ->where('status', BookingStatusEnum::COMPLETED->value)
            ->where('whatsapp_review_url_sent', false)
            ->where('created_at', '>' , Carbon::create(2025, 6, 1))
            ->with('dates')
            ->get()
            ->filter(function ($booking) use ($yesterday) {
                $lastDate = $booking->getLastDate();
                return $lastDate && Carbon::parse($lastDate->booking_date)->lt($yesterday);
            });

    

        Log::info(__CLASS__, ["booking_ids" => $completedBookings->pluck("id")]);

        $successCount = 0;
        $failCount = 0;
        
        foreach ($completedBookings as $booking) {
            $user = $booking->user;
            
            // Check if user has phone number and country code
            if (empty($user->phone) || empty($user->c_code)) {
                Log::warning("Skipping notification for booking - missing phone data", [
                    'booking_id' => $booking->id,
                    'user_id' => $user->id,
                    'has_phone' => !empty($user->phone),
                    'has_country_code' => !empty($user->c_code)
                ]);
                $failCount++;
                continue;
            }
            $experienceUrl = route('experiences.show', ['id' => $booking->experience->unique_id, 'slug' => $booking->experience->slug_en, 'phoneNumber' => $user->c_code . $user->phone, 'review' => 'true']);

            try {
                $this->info("Sending notification for booking {$booking->id}");
                $user->notify(new BookingReviewNotification($experienceUrl));
                $booking->update(['whatsapp_review_url_sent' => true]);
                $this->info("Successfully sent review notification for booking #{$booking->id}");
                $successCount++;
            } catch (\Exception $e) {
                Log::error('Error sending WhatsApp message', [
                    'exception' => $e->getMessage(),
                    'booking_id' => $booking->id,
                    'user_id' => $user->id,
                    'phone' => $user->c_code . $user->phone
                ]);
                $this->error("Failed sending review notification for booking #{$booking->id}: {$e->getMessage()}");
                $failCount++;
            }
        }
        
        $this->info("Notification summary: {$successCount} sent successfully, {$failCount} failed");
        Log::info(__CLASS__, ["processed_bookings" => [
            'total' => $completedBookings->count(),
            'success' => $successCount,
            'failed' => $failCount
        ]]);
        
    }
}

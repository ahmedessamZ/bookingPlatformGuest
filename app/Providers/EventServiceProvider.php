<?php

namespace App\Providers;

use App\Events\AfterApproveBooking;
use App\Events\AfterCancelBooking;
use App\Events\AfterPayBooking;
use App\Events\AfterRejectBooking;
use App\Listeners\SendAfterApprovedNotificationListener;
use App\Listeners\SendAfterCancelledNotificationListener;
use App\Listeners\SendAfterPaidNotificationListener;
use App\Listeners\SendAfterRejectedNotificationListener;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {

    }
}

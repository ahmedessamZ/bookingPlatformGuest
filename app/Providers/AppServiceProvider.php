<?php

namespace App\Providers;

use App\Broadcasting\FcmChannel;
use App\Broadcasting\SmsChannel;
use App\Broadcasting\WhatsappChannel;
use App\Classes\Payment\DTOs\PaymentDTO;
use App\Classes\Payment\Payment;
use App\Classes\Payment\PaymentInterface;
use App\Models\Admin;
use GuzzleHttp\Client;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Notification;
use App\View\Components\Layout\Footer;
use App\View\Components\Layout\Navbar;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(Authenticatable::class, Admin::class);

        Notification::resolved(function (ChannelManager $service) {
            $service->extend('sms', function () {
                return new SmsChannel(config('services.sms.username'),
                    config('services.sms.password'), config('services.sms.sendername'), config('services.sms.url'));
            });
        });

        Notification::resolved(function (ChannelManager $service) {
            $service->extend('whatsapp', function () {
                return new WhatsappChannel(config('services.whatsapp.from'), config('services.whatsapp.messaging_service_sid'));
            });
        });

        Notification::resolved(function (ChannelManager $service) {
            $service->extend('fcm', function () {
                return new FcmChannel(app(Client::class), config('services.fcm.key'));
            });
        });

        $this->app->bind(PaymentInterface::class, function () {
            $dto = (new PaymentDTO([]))->setPayfortAsGateWay();
            return Payment::create($dto);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('global', function (Request $request) {
            return Limit::perMinute(1000);
        });

        // if session currency is not set, set it to default currency
        // flush session currency 
        if (!session()->has('currency')) {
            session(['currency' => config('app.default_currency')]);
        }

        // load navbar component
        Blade::component("layout.navbar", Navbar::class);
        Blade::component("layout.footer", Footer::class);
    }
}

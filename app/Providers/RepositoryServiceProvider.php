<?php

namespace App\Providers;

use App\Repositories\AboutUsRepository;
use App\Repositories\BlogRepository;
use App\Repositories\BookingRepository;
use App\Repositories\CityRepository;
use App\Repositories\ConfigurationRepository;
use App\Repositories\ContactUsRepository;
use App\Repositories\CountryRepository;
use App\Repositories\CurrencyRepository;
use App\Repositories\ExperienceGalleryRepository;
use App\Repositories\ExperienceTimeRepository;
use App\Repositories\FaqRepository;
use App\Repositories\FeedBackRepository;
use App\Repositories\Interfaces\AboutUsRepositoryInterface;
use App\Repositories\Interfaces\BookingRepositoryInterface;
use App\Repositories\Interfaces\CityRepositoryInterface;
use App\Repositories\Interfaces\ConfigurationRepositoryInterface;
use App\Repositories\Interfaces\ContactUsRepositoryInterface;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\CurrencyRepositoryInterface;
use App\Repositories\Interfaces\ExperienceGalleryRepositoryInterface;
use App\Repositories\Interfaces\ExperienceTimeRepositoryInterface;
use App\Repositories\Interfaces\FaqRepositoryInterface;
use App\Repositories\Interfaces\FeedBackRepositoryInterface;
use App\Repositories\CategoryRepository;
use App\Repositories\ExperienceRepository;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Repositories\Interfaces\ExperienceRepositoryInterface;
use App\Repositories\Interfaces\NotificationRepositoryInterface;
use App\Repositories\Interfaces\NotificationTokenRepositoryInterface;
use App\Repositories\Interfaces\ReviewsRepositoryInterface;
use App\Repositories\Interfaces\UploadRepositoryInterface;
use App\Repositories\MediaRepository;
use App\Repositories\NotificationRepository;
use App\Repositories\NotificationTokenRepository;
use App\Repositories\HostLanguageRepository;
use App\Repositories\Interfaces\BlogRepositoryInterface;
use App\Repositories\Interfaces\HostLanguageRepositoryInterface;
use App\Repositories\Interfaces\MediaRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\UserVerificationRepositoryInterface;
use App\Repositories\ReviewsRepository;
use App\Repositories\UploadRepository;
use App\Repositories\UserRepository;
use App\Repositories\UserVerificationRepository;
use App\Repositories\Interfaces\testimonialRepositoryInterface;
use App\Repositories\testimonialRepository;
use App\Repositories\Interfaces\SeoRepositoryInterface;
use App\Repositories\SeoRepository;
use Illuminate\Support\ServiceProvider;
use App\Repositories\B2bRepository;
use App\Repositories\Interfaces\B2bRepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(UserVerificationRepositoryInterface::class, UserVerificationRepository::class);
        $this->app->bind(HostLanguageRepositoryInterface::class, HostLanguageRepository::class);
        $this->app->bind(NotificationRepositoryInterface::class, NotificationRepository::class);
        $this->app->bind(NotificationTokenRepositoryInterface::class, NotificationTokenRepository::class);
        $this->app->bind(ExperienceRepositoryInterface::class, ExperienceRepository::class);
        $this->app->bind(CategoryRepositoryInterface::class, CategoryRepository::class);
        $this->app->bind(BookingRepositoryInterface::class, BookingRepository::class);
        $this->app->bind(FeedBackRepositoryInterface::class, FeedBackRepository::class);
        $this->app->bind(ConfigurationRepositoryInterface::class, ConfigurationRepository::class);
        $this->app->bind(ContactUsRepositoryInterface::class, ContactUsRepository::class);
        $this->app->bind(FaqRepositoryInterface::class, FaqRepository::class);
        $this->app->bind(AboutUsRepositoryInterface::class, AboutUsRepository::class);
        $this->app->bind(CountryRepositoryInterface::class, CountryRepository::class);
        $this->app->bind(CurrencyRepositoryInterface::class, CurrencyRepository::class);
        $this->app->bind(CityRepositoryInterface::class, CityRepository::class);
        $this->app->bind(UploadRepositoryInterface::class, UploadRepository::class);
        $this->app->bind(MediaRepositoryInterface::class, MediaRepository::class);
        $this->app->bind(ExperienceGalleryRepositoryInterface::class, ExperienceGalleryRepository::class);
        $this->app->bind(ReviewsRepositoryInterface::class, ReviewsRepository::class);
        $this->app->bind(BlogRepositoryInterface::class, BlogRepository::class);
        $this->app->bind(ExperienceTimeRepositoryInterface::class, ExperienceTimeRepository::class);
        $this->app->bind(testimonialRepositoryInterface::class, testimonialRepository::class);
        $this->app->bind(SeoRepositoryInterface::class, SeoRepository::class);

        $this->app->bind(B2bRepositoryInterface::class, B2bRepository::class);
    }
}

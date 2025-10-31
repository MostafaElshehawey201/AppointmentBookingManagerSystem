<?php

namespace App\Providers;

use App\Interfaces\Admin\AdminAuthInterface;
use App\Interfaces\Admin\AdminAuthResendOtpInterface;
use App\Interfaces\Admin\AdminOtpInterface;
use App\Repositories\Admin\AdminAuthRepositories;
use App\Repositories\Admin\AdminAuthRepository;
use App\Repositories\Admin\AdminAuthResendOtpRepository;
use App\Repositories\Admin\AdminOtpRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            AdminAuthInterface::class,
            AdminAuthRepository::class,
        );
        $this->app->bind(
            AdminOtpInterface::class,
            AdminOtpRepository::class,
        );
        $this->app->bind(
            AdminAuthResendOtpInterface::class,
            AdminAuthResendOtpRepository::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

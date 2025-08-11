<?php

namespace App\Providers;

use App\Repositories\OnboardingRepository;
use Illuminate\Support\ServiceProvider;
use App\Interfaces\OnboardingInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(OnboardingInterface::class, OnboardingRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

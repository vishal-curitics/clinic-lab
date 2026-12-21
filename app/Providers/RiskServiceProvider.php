<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\RiskScoreCalculator;
use App\Services\HccCalculator;

class RiskServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            RiskScoreCalculator::class,
            HccCalculator::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

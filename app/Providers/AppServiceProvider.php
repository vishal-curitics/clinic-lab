<?php

namespace App\Providers;

use App\Contracts\RiskScoreCalculator;
use App\Services\HccCalculator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RiskScoreCalculator::class, HccCalculator::class);
    }
    // public function register(): void
    // {
    //     //
    // }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventSilentlyDiscardingAttributes(! app()->isProduction());
    }
}

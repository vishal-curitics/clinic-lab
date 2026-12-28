<?php

namespace App\Providers;

use App\Contracts\RiskScoreCalculator;
use App\Models\Member;
// use App\Models\CarePlanGoal;
use App\Models\Encounter;
use App\Models\User;
use App\Services\HccCalculator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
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

        Relation::enforceMorphMap([
            'member' => Member::class,
            'encounter'=> Encounter::class,
            // 'care_plan_goal' => CarePlanGoal::class,
            'user' => User::class
        ]);
        Relation::enforceMorphMap([
            'member' => Member::class,
            'encounter' => Encounter::class,
        ]);
    }


}

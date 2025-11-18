<?php

namespace App\Providers;

use App\Models\AdoptionApplication;
use App\Models\AnimalAbuseReport;
use App\Models\MissingPetReport;
use App\Models\SurrenderApplication;
use App\Observers\AdoptionApplicationObserver;
use App\Observers\AnimalAbuseReportObserver;
use App\Observers\MissingPetReportObserver;
use App\Observers\SurrenderApplicationObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::unguard();
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        AdoptionApplication::observe(AdoptionApplicationObserver::class);
        SurrenderApplication::observe(SurrenderApplicationObserver::class);
        MissingPetReport::observe(MissingPetReportObserver::class);
        AnimalAbuseReport::observe(AnimalAbuseReportObserver::class);
    }
}

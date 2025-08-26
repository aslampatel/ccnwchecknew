<?php

namespace App\Providers;

use App\Models\Organisation;
use App\Models\Company;
use App\Models\Job;
use App\Observers\OrganisationObserver;
use App\Observers\CompanyObserver;
use App\Observers\JobObserver;
use Illuminate\Support\ServiceProvider;

class ObserverServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        // Organisation::observe(OrganisationObserver::class);
        // Company::observe(CompanyObserver::class);
        // Job::observe(JobObserver::class);
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}

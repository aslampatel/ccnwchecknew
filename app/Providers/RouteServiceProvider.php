<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use App\Models\Entity;
use App\Models\Client;
use App\Models\Job;
use App\Models\Vendor;
use App\Models\Round;
use Auth;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        /*
         * The resolution logic is customised to check for the
         * user's selected company
         */

         /*
         |-------------------------------------------------------------------
         | The resolution logic is customised to check
         | for the user's selected company
         |-------------------------------------------------------------------
         */

        Route::bind('client', function($value)
        {
            // Get the user's selected company choice
            $companyId = Auth::user()->companyChoice->company_id;

            return Client::where('id', $value)
                         ->where('company_id', $companyId)
                         ->first();
        });


        Route::bind('entity', function($value, $route)
        {
            // Get the user's selected company choice
            $companyId = Auth::user()->companyChoice->company_id;

            // Start building the query
            $query = Entity::where('id', $value)
                           ->whereHas('client', function($query) use ($companyId){
                               $query->where('company_id', $companyId);
                           });

            // Check for the client parameter
            if ($client = $route->parameter('client'))
            {
                $query = $query->where('client_id', $client->id);
            }

            return $query->first();
        });


        Route::bind('job', function($value, $route)
        {
            $builder = Job::where('id', $value);

            if (Auth::user()->hasRole(['owner', 'admin', 'manager'])) {
                // Get the user's selected company choice
                $companyId = Auth::user()->companyChoice->company_id;
                $builder = $builder->where('company_id', $companyId);
            }

            if (Auth::user()->hasRole(['vendor'])) {
                $builder = $builder->where('vendor_id', Auth::user()->vendor->id);
            }

            // Check for the entity parameter
            if ($entity = $route->parameter('entity'))
            {
                $builder = $builder->where('entity_id', $entity->id);
            }

            if ($round = $route->parameter('round'))
            {
                $builder = $builder->where('round_id', $round->id);
            }

            return $builder->first();
        });


        Route::bind('vendor', function($value, $route)
        {
            // Get the user's selected company choice
            $companyId = Auth::user()->companyChoice->company_id;

            // Start building the query
            $query = Vendor::where('id', $value)
                           ->where('company_id', $companyId);

            return $query->first();
        });


        Route::bind('round', function($value, $route)
        {
            $builder = Round::where('id', $value);

            // NOTE: Better to use a regex here
            if ($route->getPrefix() !== 'api/rounds') {

                if (Auth::user()->hasRole(['owner', 'admin', 'manager'])) {
                    // Get the user's selected company choice
                    $companyId = Auth::user()->companyChoice->company_id;
                    $builder = $builder->where('company_id', $companyId);
                }

                if (Auth::user()->hasRole(['vendor'])) {
                    $builder = $builder->where('vendor_id', Auth::user()->vendor->id);
                }

                return $builder->first();
            }

            return Round::find($value);
        });
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapApiRoutes();

        $this->mapWebRoutes();

        //
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapWebRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/web.php'));
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::prefix('api')
             ->middleware('api')
             ->namespace($this->namespace)
             ->group(base_path('routes/api.php'));
    }
}

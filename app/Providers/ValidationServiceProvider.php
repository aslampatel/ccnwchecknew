<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;
use App\Models\Organisation;
use App\Models\User;
use Auth;
use Carbon\Carbon;

class ValidationServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Check if the user is sending an invitation to theirselves
        Validator::extend('self_invite', function ($attribute, $value, $parameters, $validator) {
            // Attempt to get the user
            $user = User::withTrashed()->where($attribute, $value)->first();
            // Check if the user is the one who is authenticated
            if ($user && $user->is(Auth::user())) {
                // The user not allowed to send an invite to himself
                return false;
            }
            return true;
        });

        // Limit the number of active organisations a user can have
        Validator::extend('limit_active', function ($attribute, $value, $parameters, $validator) {
            // Get the organisations created by the authenticated user
            $organisations = Organisation::withTrashed()
                ->where('id', Auth::user()->organisation_id)
                ->get();
            // Check if there are any active organisations
            if ($organisations->contains('is_active', TRUE)) {
                return false;
            }
            return true;
        });


        Validator::extend('completed_in_month', function ($attribute, $value, $parameters, $validator) {
            $date = new Carbon($value);

            return Carbon::today()->startOfMonth() <= $date && $date < Carbon::today()->endOfMonth();
        }, 'Job should be completed in the current month');
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}

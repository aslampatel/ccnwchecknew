<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class CheckIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        /*
        |--------------------------------------------------------------------------
        | We get an instance of the user. First, we check if they belong to an active
        | organisation. If they do, we check if their account is active within
        | that organisation.
        |
        */

        // Get an instance of the user
        $user = $request->user();
        // Get the user role name
        $role = $user->roles->first()->name;
        // Check if the user is glabally active
        $globallyActive = $user->is_active;

        // This middleware is only for owner/admins/managers roles 
        if (($role != 'owner') && ($role !== 'admin') && ($role !== 'manager'))
        {
            // The CheckUserIsActive middleware is for other roles
            return $next($request);
        }

        // Check if the user belongs to an active organisation
        $organisation = $user->organisations()->where('organisations.is_active', TRUE)->first();
        // Check if the user is active within this organisation
        $activeInOrganisation = $organisation ? $organisation->pivot->is_active : FALSE;
        // Instantiate the errors array
        $errors = array();

        // ADMINS AND MANAGERS
        // Make sure that a user is active, belongs to an active organisation
        // and is active within that organisation
        if (($role !== 'owner') and (!$organisation or !$globallyActive or !$activeInOrganisation))
        {
            Auth::logout();
            $errors = ['email' => trans('auth.deactivated')];
        }

        // MANAGERS ONLY
        if (($role !== 'admin') and ($role !== 'owner')) {
            // Get the active companies the user belongs to
            $companies = $user->companies()->where('companies.is_active', TRUE)->get();
            // Check that the user belongs to at least one active company
            $company = $companies->isNotEmpty();
            // Check that the user is active in at least one of the companies
            $activeInCompany = $companies->where('pivot.is_active', TRUE)->first();
            // Make sure users belong to at least one active company
            // and are active within
            if (!$company or !$activeInCompany) {
                Auth::logout();
                $errors = ['email' => trans('auth.deactivated')];
            }
        }

        if(!empty(array_filter($errors))) {
            if ($request->expectsJson()) {
                return response()->json($errors, 422);
            }

            return redirect()->back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors($errors);
        }


        return $next($request);
    }
}

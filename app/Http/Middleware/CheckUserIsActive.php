<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class CheckUserIsActive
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
        | company. If they do, we check if their account is active within
        | that company.
        |
        */

        // Get an instance of the user
        $user = $request->user();
        // Get the user role name
        $role = $user->roles->first()->name;
        // This middleware is for roles other than owner/admin/manager
        if ($role == 'owner' || $role == 'admin' || $role == 'manager') {
            // The CheckIsActive middle ware is for those users
            return $next($request);
        }
        // Check if the user is glabally active
        $globallyActive = $user->is_active;

        // NHI added for client-admin
        if($role == 'client-admin'){
            return $next($request); 
        }  

        // Check if the company the front-end user belongs to is active
        if ($role == 'vendor') {
            // Get the vendor account
            $account = $user->vendor;
            // Get the vendor company
            $company = $account->company;
        } else if ($role == 'subcontractor') {
            // Get the subcontractor account (NOT IMPLEMENTED YET)
            $account = $user->subcontractor;
            // Get the subcontractor company
            $company = $account->vendor->company;
        }

        // Check that the company is active
        $companyIsActive = $company->getOriginal('is_active');
        // Check if the organisation the company belongs to is active
        $organisationIsActive = $company->organisation->getOriginal('is_active');
        // Check if the user is active within this company
        $activeInCompany = $account ? $account->is_active : FALSE;
        // Instantiate the errors array
        $errors = array();

        if (!$organisationIsActive or !$companyIsActive or !$globallyActive or !$activeInCompany)
        {
            Auth::logout();
            $errors = ['email' => trans('auth.deactivated')];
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

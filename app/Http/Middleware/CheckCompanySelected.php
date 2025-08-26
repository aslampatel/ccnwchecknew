<?php

namespace App\Http\Middleware;

use Closure;

class CheckCompanySelected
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
        // Get an instance of the user making the request
        $user = $request->user();

        $role = $user->roles->first()->name;

        // A company choice is only required for owner/admin/manager roles
        if (($role != 'owner') && ($role !== 'admin') && ($role !== 'manager'))
        {
            return $next($request);
        }

        // If no company role was selected, then redirect to dashboard and show message
        if (!$user->companyChoice) {
            return redirect()->route('home')
                    ->withErrors('Please select a company');
        }
        
        return $next($request);
    }
}

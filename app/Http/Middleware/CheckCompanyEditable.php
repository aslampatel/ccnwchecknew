<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Company;

class CheckCompanyEditable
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
        if ($request->companyId) {
            // Get an instance of the company
            $company = Company::find($request->companyId);
            // Get the status of the company
            $active = $company->getOriginal('is_active');

            // If the organisation is not active
            if (!$active) {
                return back()->withErrors('Unauthorised request');
            }
        }

        return $next($request);
    }
}

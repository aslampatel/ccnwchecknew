<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Organisation;

class CheckOrganisationEditable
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
        if ($request->organisationId) {
            // Get an instance of the organisation
            $organisation = Organisation::find($request->organisationId);
            // Get the status of the organisation
            $active = $organisation->getOriginal('is_active');
            // If the organisation is not active
            if (!$active) {
                return back()->withErrors('Unauthorised request');
            }
        }
        return $next($request);
    }
}

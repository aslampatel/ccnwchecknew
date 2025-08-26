<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Organisation;

class CheckOrganisation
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
        // Attempt to find an active organisation
        $organisation = $request->user()->organisations()
                                        ->where('organisations.is_active', TRUE)
                                        ->first();
        // Make sure the owner can only have one active organisation
        if ($organisation) {
            return redirect()->route('admin.organisations.index')
                             ->withErrors('You already have an active organisation');
        }

        return $next($request);
    }
}

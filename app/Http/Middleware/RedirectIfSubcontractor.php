<?php

namespace App\Http\Middleware;

use Closure;

class RedirectIfSubcontractor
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
        if (auth()->user()->hasRole(['subcontractor'])) {
            return redirect()->route('frontend.subcontractor.download');
        }
        //  for all other roles
        return $next($request);
    }
}

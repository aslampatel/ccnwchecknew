<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;

class CheckUserEditable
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
        if ($request->userId) {
            // Get an instance of the user
            $user = User::find($request->userId);
            // Get the status of the user
            $active = $user->getOriginal('is_active');
            // If the user is not active
            if (!$active) {
                return back()->withErrors('Unauthorised request');
            }
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

class AuthorizeCanAny
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$permissions)
    {

        // dd($permissions);
        if (!$request->user()) {
            throw new AuthorizationException();
        }

        foreach ($permissions as $permission) {

            if(request()->user()->can($permission))
            {
                return $next($request);
            }

        }

        throw new AuthorizationException();


    }
}

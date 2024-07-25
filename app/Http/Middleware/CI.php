<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CI
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
         //START:: Access for CI
         if (Auth::check()) {
            if (Auth::user()->group_id != 3) {
                return redirect('dashboard');
            }
        } else {
            return redirect('/');
        }
        //END:: Access for CI
        return $next($request);
    }
}

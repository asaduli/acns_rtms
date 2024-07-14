<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class trgNcoClerk {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {

        //START:: Access for Trg NCO Clerk
        if (Auth::check()) {
            if (!in_array(Auth::user()->group_id, [10])) {
                return redirect('dashboard');
            }
        } else {
            return redirect('/');
        }
        //END:: Access for Trg NCO Clerk

        return $next($request);
    }

}

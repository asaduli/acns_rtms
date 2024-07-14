<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class centerPlCmdr {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {

        //START:: Access for Center Platoon Cmder
        if (Auth::check()) {
            if (!in_array(Auth::user()->group_id, [8])) {
                return redirect('dashboard');
            }
        } else {
            return redirect('/');
        }
        //END:: Access for Center Platoon Cmder
        return $next($request);
    }

}

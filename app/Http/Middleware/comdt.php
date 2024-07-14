<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class comdt {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {

        //START:: Access for comdt
        if (Auth::check()) {
            if (!in_array(Auth::user()->group_id, [1])) {
                return redirect('dashboard');
            }
        } else {
            return redirect('/');
        }
        //END:: Access for comdt

        return $next($request);
    }

}

<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class recordObserver {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {

        //START:: Access for dyComdt
        if (Auth::check()) {
            if (!in_array(Auth::user()->group_id, [13])) {
                return redirect('dashboard');
            }
        } else {
            return redirect('/');
        }
        //END:: Access for dyComdt

        return $next($request);
    }

}

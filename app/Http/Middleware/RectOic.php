<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RectOic {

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
            if (Auth::user()->group_id !=6 ) {
                return redirect('dashboard');
            }
        } else {
            return redirect('/');
        }
        //END:: Access for dyComdt

        return $next($request);
    }

}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class BtyComd {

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
            if (Auth::user()->group_id !=5 ) {
                return redirect('dashboard');
            }
        } else {
            return redirect('/');
        }
        //END:: Access for comdt

        return $next($request);
    }

}

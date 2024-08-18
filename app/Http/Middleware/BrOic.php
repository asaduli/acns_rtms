<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class BrOic {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {

        //START:: Access for TrgCellOic
        if (Auth::check()) {
            if (Auth::user()->group_id !=7 ) {
                return redirect('dashboard');
            }
        } else {
            return redirect('/');
        }
        //END:: Access for TrgCellOic

        return $next($request);
    }

}

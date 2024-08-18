<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class DocumentUser {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {

        //START:: Access for Center User
        if (Auth::check()) {
            if (!in_array(Auth::user()->group_id, [3, 4, 5, 6, 7, 8])) {
                return redirect('dashboard');
            }
        } else {
            return redirect('/');
        }
        //END:: Access for Center User
        return $next($request);
    }

}

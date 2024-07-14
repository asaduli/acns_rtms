<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class centerAdmin {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {
        if (Auth::check()) {
            if (!in_array(Auth::user()->group_id, [5])) {
                return redirect('dashboard');
            }
        } else {
            return redirect('/');
        }
        return $next($request);
    }

}

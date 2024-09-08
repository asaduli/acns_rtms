<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AllUsersReport {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {

        if (Auth::check()) {
            if (!in_array(Auth::user()->group_id, [1, 2, 3, 4, 5, 6,7,8])) {
                return redirect('dashboard');
            }
        } else {
            return redirect('/');
        }

        // access Pa Observer/Hq Observer / center Observer/ supperAdmin /Admin
        return $next($request);
    }

}

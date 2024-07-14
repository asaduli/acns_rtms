<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class hqArtdocObserver {

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next) {
        //START:: Access for HQ Artdoc Observer
        if (Auth::check()) {
            if (!in_array(Auth::user()->group_id, [2])) {
                return redirect('dashboard');
            }
        } else {
            return redirect('/');
        }
        //END:: Access for HQ Artdoc Observer
        return $next($request);
    }

}

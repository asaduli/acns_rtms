<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Observer
{

    public function handle(Request $request, Closure $next)
    {
             //START:: Access for Observer
             if (Auth::check()) {
                if (!in_array(Auth::user()->group_id, [1])) {
                    return redirect('dashboard');
                }
            } else {
                return redirect('/');
            }
            //END:: Access for dyComdt
        return $next($request);
    }
}

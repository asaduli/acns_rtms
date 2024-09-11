<?php

namespace App\Http\Middleware;

use App\Exceptions\NoActiveTrainingYearFoundException;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Closure;

class ActiveTrainingYear
{
    public function handle(Request $request, Closure $next)
    {
        if(is_null($activeTrainingYear = TrainingYear::active()->first())){
            throw new NoActiveTrainingYearFoundException;
        }

        return $next($request);
    }
}

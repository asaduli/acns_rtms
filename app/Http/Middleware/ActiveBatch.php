<?php

namespace App\Http\Middleware;

use App\Exceptions\NoActiveBatchFoundException;
use App\Exceptions\NoActiveTrainingYearFoundException;
use App\Models\TrainingYear;
use Illuminate\Http\Request;
use Closure;

class ActiveBatch
{
    public function handle(Request $request, Closure $next)
    {
        if(is_null($activeTrainingYear = TrainingYear::active()->first())){
            throw new NoActiveTrainingYearFoundException;
        }

        if(is_null($activeTrainingYear->batches()->active()->first())){
            throw new NoActiveBatchFoundException;
        }

        return $next($request);
    }
}

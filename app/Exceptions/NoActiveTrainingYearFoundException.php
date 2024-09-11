<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Support\Str;

class NoActiveTrainingYearFoundException extends Exception
{
    public function render($request)
    {
        $label = Str::of($request->path())->afterLast('/')->snake()->upper()->__toString();
        $void['header'] = __("label.$label");
        $void['body'] = __('label.THERE_IS_NO_ACTIVE_TRAINING_YEAR');
        return view('layouts.void', compact('void'));
    }
}

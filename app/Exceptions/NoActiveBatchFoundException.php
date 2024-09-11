<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Support\Str;

class NoActiveBatchFoundException extends Exception
{
    public function render($request)
    {
        $label = Str::of($request->path())->afterLast('/')->snake()->upper()->__toString();
        $void['header'] = __("label.$label");
        $void['body'] = __('label.THERE_IS_NO_ACTIVE_BATCH');
        return view('layouts.void', compact('void'));
    }
}

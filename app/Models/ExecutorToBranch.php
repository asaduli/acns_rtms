<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ExecutorToBranch extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'executor_to_branch';
    public $timestamps = false;

    public static function boot()
    {
        parent::boot();


        static::updating(function ($post) {
            $post->updated_by = Auth::user()->id;
        });
    }
}

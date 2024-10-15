<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ModifyRctPosition extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'rct_modify_position';
    public $timestamps = false;

    public static function boot() {
        parent::boot();

        static::updating(function($post) {
            $post->updated_by = Auth::id();
        });
    }
}

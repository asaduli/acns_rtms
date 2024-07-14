<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class RecruitToTrade extends Model {

    protected $primaryKey = 'id';
    protected $table = 'recruit_to_trade';
    public $timestamps = false;

    public static function boot() {
        parent::boot();

        static::updating(function($post) {
            $post->updated_by = Auth::user()->id;
        });
    }

}

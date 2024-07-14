<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class InstObservationMarkingLock extends Model {

    protected $primaryKey = 'id';
    protected $table = 'inst_obsn_marking_lock';
    public $timestamps = false;

    public static function boot() {
        parent::boot();

        static::updating(function($post) {
            $post->updated_by = Auth::user()->id;
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class TermToParticular extends Model {
    protected $primaryKey = 'id';
    protected $table = 'term_to_particular';
    public $timestamps = false;

    public static function boot() {
        parent::boot();
        static::updating(function($post) {
            $post->updated_by = Auth::user()->id;
        });
    }
}

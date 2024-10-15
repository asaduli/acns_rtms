<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class TermToBatch extends Model {

    protected $primaryKey = 'id';
    protected $table = 'term_to_batch';
    public $timestamps = false;

    public function scopeActive($query){
        $query->where('active', '1');
    }

}

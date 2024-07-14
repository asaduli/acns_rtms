<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ParticularMarkingLock extends Model {

    protected $primaryKey = 'id';
    protected $table = 'particular_marking_lock';
    public $timestamps = false;
}

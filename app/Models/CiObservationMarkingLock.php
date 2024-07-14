<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CiObservationMarkingLock extends Model {

    protected $primaryKey = 'id';
    protected $table = 'ci_observation_marking_lock';
    public $timestamps = false;
}

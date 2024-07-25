<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class BatteryInstObservationMarkingLock extends Model {

    protected $primaryKey = 'id';
    protected $table = 'battery_inst_obsn_marking_lock';
    public $timestamps = false;
}

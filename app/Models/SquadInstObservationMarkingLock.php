<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SquadInstObservationMarkingLock extends Model {

    protected $primaryKey = 'id';
    protected $table = 'squad_inst_obsn_marking_lock';
    public $timestamps = false;
}

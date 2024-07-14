<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CompanyInstObservationMarkingLock extends Model {

    protected $primaryKey = 'id';
    protected $table = 'company_inst_obsn_marking_lock';
    public $timestamps = false;
}

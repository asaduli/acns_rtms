<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class EventMarkingLock extends Model {

    protected $primaryKey = 'id';
    protected $table = 'event_marking_lock';
    public $timestamps = false;
}

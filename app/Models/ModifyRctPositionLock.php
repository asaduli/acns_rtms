<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ModifyRctPositionLock extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'rct_modify_position_lock';
    public $timestamps = false;
}

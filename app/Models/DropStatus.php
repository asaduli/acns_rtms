<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class DropStatus extends Model {

    protected $primaryKey = 'id';
    protected $table = 'drop_status';
    public $timestamps = false;

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Configuration extends Model {

    protected $primaryKey = 'id';
    protected $table = 'configuration';
    public $timestamps = false;

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DyComdtObservationMarkingLock extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'dy_comdt_observation_marking_lock';
    public $timestamps = false;
}

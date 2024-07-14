<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BnComdObservationMarkingLock extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'bn_comd_observation_marking_lock';
    public $timestamps = false;
}

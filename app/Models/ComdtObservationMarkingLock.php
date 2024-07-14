<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComdtObservationMarkingLock extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $table = 'comdt_observation_marking_lock';
    public $timestamps = false;
}

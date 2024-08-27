<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObservationMarkingLock extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'observation_marking_lock';
    protected $fillable = [
        'batch_id',
        'observer_id',
        'status',
        'locked_at',
        'locked_by',
    ];  // Attributes that are mass assignable.
    public $timestamps = false;
}

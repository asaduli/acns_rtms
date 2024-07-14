<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenaltyWtDistr extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'penalty_wt_distr';
    public $timestamps = false;
    
}

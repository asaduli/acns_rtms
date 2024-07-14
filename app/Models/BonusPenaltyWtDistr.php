<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonusPenaltyWtDistr extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'bonus_penalty_wt_distr';
    public $timestamps = false;
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonusPenaltyMks extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    protected $table = 'bonus_penalty_marking';
    public $timestamps = false;
}

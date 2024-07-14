<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonusPenaltyConfiguration extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'bonus_penalty_configuration';
    public $timestamps = false;

}

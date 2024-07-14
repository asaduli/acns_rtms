<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonusWtDistr extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'bonus_wt_distr';
    public $timestamps = false;
}

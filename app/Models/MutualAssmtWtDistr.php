<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutualAssmtWtDistr extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table ='mutual_assmt_wt_distr';
    public $timestamps = false;
}

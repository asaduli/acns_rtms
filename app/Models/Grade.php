<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'rec_grade';
    public $timestamps = false;
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class AcademicLevel extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'rec_academic_level';
    public $timestamps = false;
}

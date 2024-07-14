<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstructorGradeMks extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'instructor_grade_mks';
    public $timestamps = false;
    
}

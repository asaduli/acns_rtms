<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstructorParameterConfiguration extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'instructor_parameter_configuration';
    public $timestamps = false;
}

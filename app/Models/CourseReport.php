<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CourseReport extends Model {

    protected $primaryKey = 'id';
    protected $table = 'course_report';
    public $timestamps = false;

}

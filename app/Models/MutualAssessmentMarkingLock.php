<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutualAssessmentMarkingLock extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'mutual_assessment_marking_lock';
    public $timestamps = false;
}

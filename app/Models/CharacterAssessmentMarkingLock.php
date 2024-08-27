<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CharacterAssessmentMarkingLock extends Model
{
    use HasFactory;
    protected $table = 'character_assessment_marking_lock';
    public $timestamps = false;

}

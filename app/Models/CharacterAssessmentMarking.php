<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CharacterAssessmentMarking extends Model
{
    use HasFactory;

    protected $table = 'character_assessment_marking';
    public $timestamps = false;


}

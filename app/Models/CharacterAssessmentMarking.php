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

    // Define fillable attributes for mass assignment
    protected $fillable = ['batch_id', 'role_id', 'recruit_id', 'mark', 'weight', 'updated_at', 'updated_by'];


}

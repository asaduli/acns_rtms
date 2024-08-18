<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CharacterAssessmentToBrOic extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'id';
    protected $table = 'character_assessment_to_br_oic';
    public $timestamps = false;

    public static function boot() {
        parent::boot();

        static::updating(function($post) {
            $post->updated_by = Auth::user()->id;
        });
    }
}

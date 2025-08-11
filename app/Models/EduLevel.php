<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class EduLevel extends Model {

    protected $primaryKey = 'id';
    protected $table = 'rec_edu_level';
    public $timestamps = true;
    protected $fillable = ['recruit_id','academic_level_id','grade_id','board_id','division','result'];

    public static function boot() {
        parent::boot();
        static::creating(function ($post) {
            $post->created_by = Auth::id();
            $post->updated_by = Auth::id();
        });

        static::updating(function ($post) {
            $post->updated_by = Auth::id();
        });
    }

    public function division(){
        return $this->belongsTo(RecDivision::class, 'division');
    }

}

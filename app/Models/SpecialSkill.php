<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class SpecialSkill extends Model
{
    protected $primaryKey = 'id';
    protected $table='rec_special_skill';
    public $timestamps = true;

    protected $fillable=['recruit_id','rec_skill_id','level'];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            $post->created_by = Auth::user()->id;
            $post->updated_by = Auth::user()->id;
        });

        static::updating(function ($post) {
            $post->updated_by = Auth::user()->id;
        });
    }

}

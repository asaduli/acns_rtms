<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class RecruitToPlatoon extends Model {

    protected $primaryKey = 'id';
    protected $table = 'recruit_to_platoon';
    public $timestamps = false;

    public static function boot() {
        parent::boot();

        static::updating(function($post) {
            $post->updated_by = Auth::user()->id;
        });
    }

    public function SpecialSkill(){
        return $this->hasMany('App\Models\SpecialSkill', 'recruit_id', 'id');
    }

}

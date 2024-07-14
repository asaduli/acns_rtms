<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Recruit extends Model {

    protected $primaryKey = 'id';
    protected $table = 'recruit';
    public $timestamps = true;

    public static function boot() {
        parent::boot();
        static::creating(function($post) {
            $post->created_by = Auth::user()->id;
            $post->updated_by = Auth::user()->id;
        });

        static::updating(function($post) {
            $post->updated_by = Auth::user()->id;
        });
    }
    public function govtJobExperience() {
        return $this->hasMany('App\Models\GovtJobExperience')->where('applicable_status', '=', '1');
    }
    public function politicalActivity() {
        return $this->hasMany('App\Models\PoliticalActivity');
    }

    public function SpecialSkill(){
        return $this->hasMany('App\Models\SpecialSkill', 'recruit_id', 'id');
    }

}

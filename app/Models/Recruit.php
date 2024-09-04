<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Recruit extends Model {

    protected $table = 'recruit';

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

    public function punishments(){
        return $this->belongsToMany(Punishment::class, RecruitToPunishment::class)->withPivot(['date', 'remarks'])->withTimestamps();
    }

    // public function isPlanned(){
    //     return Batch::find($this->batch_id)->status = 0 ? true : false;
    // }

    // public function batchTrainingYear()
    // {
    //     return $this->hasOneThrough(
    //         TrainingYear::class,
    //         Batch::class,
    //         // 'mechanic_id', // Foreign key on the cars table...
    //         // 'car_id', // Foreign key on the owners table...
    //         // 'id', // Local key on the mechanics table...
    //         // 'id' // Local key on the cars table...
    //     );
    // }
}

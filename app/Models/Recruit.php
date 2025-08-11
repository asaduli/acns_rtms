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

    public function dropLog(){
        return $this->hasOne(DropLog::class);
    }

    public function isPlanned(){
        return $this->batch->trainingYear->status == 0 ? true : false;
    }

    public function batch(){
        return $this->belongsTo(Batch::class);
    }

    public function trainingYear()
    {
        return $this->batch->trainingYear();
    }

    // public function trade(){
    //     return $this->belongsTo(Trade::class);
    // }

    public function education(){
        return $this->hasMany(EduLevel::class);
    }

    public function educationSsc(){
        return $this->hasOne(EduLevel::class)->ofMany([],
            function($query){
                $query->whereAcademicLevelId(1);
            }
        );
    }

     public function educationHsc(){
        return $this->hasOne(EduLevel::class)->ofMany([],
            function($query){
                $query->whereAcademicLevelId(2);
            }
        );
    }

    // public function trade(){
    //     return $this->recruitToTrade;
    // }

    public function trade(){
        return $this->recruitToTrade->trade();
    }
    public function recruitToTrade(){
        return $this->hasOne(RecruitToTrade::class);
    }
    public function recruitToUnit(){
        return $this->hasOne(RecruitToUnit::class);
    }

    public function squads(){
        return $this->belongsToMany(Squad::class, RecruitToSquad::class)->withPivot('term_id');
    }

}

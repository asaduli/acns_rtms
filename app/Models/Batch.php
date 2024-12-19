<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Batch extends Model
{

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

    public function recruits(){
        return $this->hasMany(Recruit::class);
    }

    public function trainingYear(){
        return $this->belongsTo(TrainingYear::class);
    }

    public function paradeStateParameters(){
        return $this->belongsToMany(ParadeStateParameter::class, ParadeStateParameterToBatch::class)->withPivot('absent_period_count')->withTimestamps();
    }

    public function terms(){
        return $this->belongsToMany(Term::class, TermToBatch::class)->withPivot(['initial_date', 'termination_date', 'number_of_week', 'active']);
    }

    public function tradeDistribution(){
        return $this->hasOne(TradeDistribution::class);
    }

    public function unitDistribution(){
        return $this->hasOne(UnitDistribution::class);
    }

    public function scopeActive($query){
        $query->where('status', '1');
    }


}

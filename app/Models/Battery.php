<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Battery extends Model
{
	protected $table = 'battery';

	public static function boot() {
        parent::boot();
        static::creating(function($post) {
            $post->created_by = Auth::id();
            $post->updated_by = Auth::id();
        });

        static::updating(function($post) {
            $post->updated_by = Auth::id();
        });
    }

    public function squads(){
        return $this->belongsToMany(Squad::class, BatteryToSquad::class)->withPivot(['batch_id', 'updated_at', 'updated_by']);
    }
}

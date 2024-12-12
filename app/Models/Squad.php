<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Squad extends Model
{
	protected $table = 'squad';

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

    public function batteries(){
        return $this->belongsToMany(Battery::class, BatteryToSquad::class)->withPivot('batch_id');
    }

}

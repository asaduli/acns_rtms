<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class TrainingYear extends Model
{
	protected $primaryKey = 'id';
	protected $table = 'training_year';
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

    public function batches() {
        return $this->hasMany(Batch::class);
    }

    public function scopeActive($query){
        $query->where('status', '1');
    }
}

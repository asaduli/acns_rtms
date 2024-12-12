<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ParadeStateParameter extends Model
{
    use HasFactory;

    public static function boot(){
        parent::boot();
        static::creating(function ($post) {
            $post->created_by = Auth::id();
            $post->updated_by = Auth::id();
        });

        static::updating(function ($post) {
            $post->updated_by = Auth::id();
        });
    }

    // public function batches(){
    //     return $this->belongsToMany(Batch::class, 'parade_state_parameter_to_batch');
    // }

    public function scopeAbsent($query){
        $query->where('type', '2');
    }
}

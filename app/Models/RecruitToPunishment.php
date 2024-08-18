<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RecruitToPunishment extends Model
{
    use HasFactory;
    protected $table = 'recruit_to_punishment';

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

    public function recruit(){
        return $this->hasOne(Recruit::class, 'id', 'recruit_id');
    }

    public function punishment(){
        return $this->hasOne(Punishment::class, 'id', 'punishment_id');
    }

}

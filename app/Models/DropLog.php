<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class DropLog extends Model
{
    use HasFactory;
    protected $primaryKey = 'recruit_id';
    public $incrementing = false;
    public $timestamps = false;

    public static function booted()
    {
        static::saving(function ($post) {
            $post->updated_by = Auth::id();
            $post->updated_at = date('Y-m-d H:i:s');
        });
        // static::updating(function ($post) {
        //     $post->updated_by = Auth::id();
        //     $post->updated_at = date('Y-m-d H:i:s');
        // });
    }

    public function dropCategory(){
        return $this->belongsTo(DropCategory::class);
    }

    public function recruit(){
        return $this->belongsTo(Recruit::class);
    }

    public function scopeDropped($query,$recruitIdArray=null){
        $query->where('status',2)
         ->when($recruitIdArray,function($query,$recruitIdArray){
             return $query->whereIn('recruit_id',$recruitIdArray);
         });

    }
}

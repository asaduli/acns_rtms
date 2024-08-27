<?php

namespace App\Models;

use Auth;
use Illuminate\Database\Eloquent\Model;

class ObservationMarking extends Model
{

    protected $primaryKey = 'id';
    protected $table = 'observation_marking';
    protected $fillable = [
        'batch_id',
        'recruit_id',
        'observer_id',
        'mark',
        'weight',
        'updated_at',
        'updated_by',
    ];  // Attributes that are mass assignable.
    public $timestamps = false;

    public static function boot()
    {
        parent::boot();

        static::updating(function ($post) {
            $post->updated_by = Auth::user()->id;
        });
    }
}

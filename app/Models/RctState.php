<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Auth;

class RctState extends Model {

    protected $primaryKey = 'id';
    protected $table = 'rct_state';
    public $timestamps = false;

    protected $fillable = ['batch_id', 'term_id', 'center_id', 'platoon_id', 'state_date', 'status', 'info'];

    // public function getInfoAttribute($value){
    //     return json_decode($value, true);
    // }

    protected static function booted()
    {
        parent::boot();
        static::creating(function($rctcState) {
            $rctcState->created_at = date('Y-m-d H:i:s');
            $rctcState->created_by = Auth::user()->id;
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RecruitToTrade extends Model {

    protected $table = 'recruit_to_trade';
    protected $primaryKey = 'recruit_id';
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['trade_id', 'trade_allocation_type'];

    public static function boot() {
        parent::boot();

        static::creating(function($tuple) {
            $tuple->updated_at = date('Y-m-d H:i:s');
            $tuple->updated_by = Auth::id();
        });
        static::updating(function($tuple) {
            $tuple->updated_at = date('Y-m-d H:i:s');
            $tuple->updated_by = Auth::id();
        });
    }

    public function trade(){
        return $this->belongsTo(Trade::class);
    }

}

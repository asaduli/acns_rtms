<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Fluent;

class TradeDistribution extends Model
{
    use HasFactory;

    protected $primaryKey = 'batch_id';
    public $incrementing = false;
    protected $fillable = ['batch_id', 'demand', 'status'];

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

    // protected function demand(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn ($value) => is_countable(json_decode($value, true)) ? new Fluent(json_decode($value, true)) : null,
    //     );
    // }
}

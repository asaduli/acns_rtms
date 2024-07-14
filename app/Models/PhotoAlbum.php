<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class PhotoAlbum extends Model {

    protected $primaryKey = 'id';
    protected $table = 'photo_album';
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

    public function scopeStatus($query, $status){
        return $query->where('status', $status);
    }
}


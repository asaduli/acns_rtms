<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitBranch extends Model
{
    use HasFactory;
    protected $table = 'unit_branches';
    public $timestamps = true;


    public function unit(){
        return $this->hasMany(Unit::class);
    }

    public function scopeActive($query){
        $query->where('status', '1');
    }

}

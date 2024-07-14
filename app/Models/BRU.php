<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BRU extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'bru';
    public $timestamps = false;
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'activity_log';
    public $timestamps = false;
    protected $fillable = [
        'log_type_id',
        'causer_type_id',
        'causer_id',
        'info',
        'log_date',
    ];
    
}

<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsentRecord extends Model
{
	protected $primaryKey = 'id';
	protected $table = 'absent_record';
    public $timestamps = false;
}

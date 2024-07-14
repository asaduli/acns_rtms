<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstructorTraitMarkingLock extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'instructor_trait_marking_lock';
    public $timestamps = false;
}

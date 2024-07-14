<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstructorTraitWtSetup extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'instr_trait_assmt_wt_setup';
    public $timestamps = false;
}

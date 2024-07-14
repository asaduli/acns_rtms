<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CovidVaccineDose extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'id';
    protected $table = 'covid_vaccine_dose';
    public $timestamps = false;
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RecHealthProfile extends Model
{
    use HasFactory;

    protected $fillable = ['recruit_id', 'health_history', 'health_issue_during_training'];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            $post->created_by = Auth::id();
            $post->updated_by = Auth::id();

            $post->created_by = Auth::id();
            $post->updated_by = Auth::id();
        });

        static::updating(function ($post) {
            $post->updated_by = Auth::id();
        });
    }



    protected $casts = [
        'health_history' => 'object',
        'health_issue_during_training' => 'object',
    ];

    const HEALTH_HISTORY_OBJECT = [
        "present_disease" => [
            "diseased" => null,
            "disease_name" => null,
        ],
        "ongoing_medicine" => [
            "on_medication" => null,
            "medicine_name" => null,
        ],
        "previous_health_issue" => null,
        "covid" => [
            "affected_by_covid" => null,
            "shortness_of_breath" => null,
            "lung_infection" => null,
        ],
        "vaccine" => [
            "covid_19" => [
                0 => null,
                1 => null,
                2 => null,
            ],
            "hepatitis_b" => [
                0 => null,
                1 => null,
                2 => null,
            ],
            "tetanus" => [
                0 => null,
                1 => null,
            ]
        ],
        "family_health_history" => [
            "father" => null,
            "mother" => null,
            "hereditary_disease" => null,
        ],
        "health_test" => [
            "pulse" => null,
            "blood_pressure" => null,
            "chest_size" => [
                "normal" => null,
                "inflated" => null,
            ],
            "heart" => null,
            "lung" => null,
            "3_ball_test" => null,
            "ent" => null,
            "gross_knock_knee" => null,
            "vericose_vein" => null,
        ],
        "screening_lab_test" => [
            "cbc" => null,
            "ecg" => null,
            "cxr" => null,
            "s_creatinine" => null,
        ]
    ];


    // protected function healthHistory(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn ($value) => json_decode($value),
    //         set: fn ($value) => json_encode($value),
    //     );
    // }
    // protected function healthIssueDuringTraining(): Attribute
    // {
    //     return Attribute::make(
    //         get: fn ($value) => json_decode($value),
    //         set: fn ($value) => json_encode($value),
    //     );
    // }
}

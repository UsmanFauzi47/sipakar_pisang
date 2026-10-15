<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnosis extends Model
{
    protected $fillable = [
        'image_path',
        'image_original_name',
        'result_disease_id',
        'cf_value',
        'all_cf_results',
        'ml_probabilities',
        'ml_confidence',
        'status',
        'expert_note',
        'is_banana',
    ];

    protected $casts = [
        'all_cf_results' => 'array',
        'ml_probabilities' => 'array',
        'ml_confidence'    => 'float',
        'is_banana'      => 'boolean',
    ];

    public function resultDisease()
    {
        return $this->belongsTo(Disease::class, 'result_disease_id');
    }

    public function diagnosisSymptoms()
    {
        return $this->hasMany(DiagnosisSymptom::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiagnosisSymptom extends Model
{
    protected $fillable = ['diagnosis_id', 'symptom_id', 'detected', 'confidence'];

    public function diagnosis()
    {
        return $this->belongsTo(Diagnosis::class);
    }

    public function symptom()
    {
        return $this->belongsTo(Symptom::class);
    }
}
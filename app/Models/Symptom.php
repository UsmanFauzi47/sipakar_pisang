<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Symptom extends Model
{
    protected $fillable = ['code', 'name', 'description', 'indication'];

    public function knowledgeBase()
    {
        return $this->hasMany(KnowledgeBase::class);
    }

    public function diagnosisSymptoms()
    {
        return $this->hasMany(DiagnosisSymptom::class);
    }
}
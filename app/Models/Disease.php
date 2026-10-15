<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disease extends Model
{
    protected $fillable = [
        'code', 'name', 'local_name', 'description',
        'cause', 'impact', 'treatment',
    ];

    public function knowledgeBase()
    {
        return $this->hasMany(KnowledgeBase::class);
    }

    public function diagnoses()
    {
        return $this->hasMany(Diagnosis::class, 'result_disease_id');
    }

    public function samples()
    {
        return $this->hasMany(Sample::class);
    }

    public function referenceSamples()
    {
        return $this->hasMany(Sample::class)->where('is_reference', true);
    }
}
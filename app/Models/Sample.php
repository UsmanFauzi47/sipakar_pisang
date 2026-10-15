<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sample extends Model
{
    protected $fillable = [
        'disease_id',
        'image_path',
        'image_name',
        'is_reference',
        'label',
    ];

    public function disease()
    {
        return $this->belongsTo(Disease::class);
    }
}
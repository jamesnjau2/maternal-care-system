<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Newborn extends Model
{
    protected $fillable = [
        'patient_id', 'date_of_birth', 'weight', 'sex', 'feeding_method',
        'apgar_score_1min', 'apgar_score_5min', 'notes', 'recorded_by',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}

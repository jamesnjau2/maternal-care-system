<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FamilyPlanningRecord extends Model
{
    protected $fillable = [
        'patient_id', 'counselling_date', 'method_discussed',
        'method_adopted', 'notes', 'recorded_by',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
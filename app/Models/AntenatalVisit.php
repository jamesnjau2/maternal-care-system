<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AntenatalVisit extends Model
{
    protected $fillable = [
        'patient_id', 'visit_date', 'weight', 'blood_pressure',
        'fetal_heart_rate', 'urinalysis', 'tetanus_toxoid_given',
        'supplementation', 'complications_noted', 'high_risk_flag',
        'next_appointment_date', 'recorded_by',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
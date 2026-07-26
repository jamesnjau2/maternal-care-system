<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complication extends Model
{
    protected $fillable = [
        'patient_id', 'type', 'description', 'date_identified',
        'high_risk_flag', 'recorded_by',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function referral()
    {
        return $this->hasOne(Referral::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    protected $fillable = [
        'patient_id', 'complication_id', 'reason', 'receiving_facility',
        'referral_date', 'outcome', 'recorded_by',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function complication()
    {
        return $this->belongsTo(Complication::class);
    }
}

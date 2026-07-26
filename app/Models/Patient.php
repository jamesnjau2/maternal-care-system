<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'patient_id', 'anc_card_number', 'name', 'date_of_birth',
        'id_number', 'contact', 'next_of_kin', 'lmp_date', 'edd', 'facility_id',
    ];

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function antenatalVisits()
    {
        return $this->hasMany(AntenatalVisit::class);
    }
    public function complications()
{
    return $this->hasMany(Complication::class);
}

public function referrals()
{
    return $this->hasMany(Referral::class);
}
public function newborns()
{
    return $this->hasMany(Newborn::class);
}

public function familyPlanningRecords()
{
    return $this->hasMany(FamilyPlanningRecord::class);
}
}

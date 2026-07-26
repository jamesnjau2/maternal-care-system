<?php

namespace App\Exports;

use App\Models\AntenatalVisit;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AntenatalVisitsExport implements FromCollection, WithHeadings
{
    protected $from;
    protected $to;

    public function __construct($from, $to)
    {
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        return AntenatalVisit::with('patient')
            ->whereBetween('visit_date', [$this->from, $this->to])
            ->orderBy('visit_date')
            ->get()
            ->map(function ($visit) {
                return [
                    'Patient Name' => $visit->patient->name,
                    'Patient ID' => $visit->patient->patient_id,
                    'Visit Date' => $visit->visit_date,
                    'Weight' => $visit->weight,
                    'Blood Pressure' => $visit->blood_pressure,
                    'FHR' => $visit->fetal_heart_rate,
                    'High Risk' => $visit->high_risk_flag ? 'Yes' : 'No',
                    'Next Appointment' => $visit->next_appointment_date,
                ];
            });
    }

    public function headings(): array
    {
        return ['Patient Name', 'Patient ID', 'Visit Date', 'Weight', 'Blood Pressure', 'FHR', 'High Risk', 'Next Appointment'];
    }
}

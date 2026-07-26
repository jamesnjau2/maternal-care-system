<?php

namespace App\Http\Controllers;

use App\Models\AntenatalVisit;
use App\Models\Patient;
use Illuminate\Http\Request;
use App\Services\AuditLogger;

class AntenatalVisitController extends Controller
{
    // Show form to add a visit for a specific patient
    public function create(Patient $patient)
    {
        return view('visits.create', compact('patient'));
    }

    // Save the visit
    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'visit_date' => 'required|date',
            'weight' => 'nullable|numeric',
            'blood_pressure' => 'nullable|string|max:20',
            'fetal_heart_rate' => 'nullable|integer',
            'urinalysis' => 'nullable|string',
            'tetanus_toxoid_given' => 'boolean',
            'supplementation' => 'nullable|string',
            'complications_noted' => 'nullable|string',
            'next_appointment_date' => 'nullable|date',
        ]);

        $validated['patient_id'] = $patient->id;
        $validated['recorded_by'] = auth()->id();

        // simple auto-flag logic example — expand later based on rules
        $validated['high_risk_flag'] = !empty($validated['complications_noted']);

        AntenatalVisit::create($validated);
        $visit = AntenatalVisit::create($validated);

        AuditLogger::log('created', 'AntenatalVisit', $visit->id, "Recorded antenatal visit for patient ID {$patient->id}");
        return redirect()->route('patients.show', $patient)
            ->with('success', 'Antenatal visit recorded successfully.');
    }

    // Show visit history for a patient
    public function index(Patient $patient)
    {
        $visits = $patient->antenatalVisits()->orderBy('visit_date', 'desc')->get();
        return view('visits.index', compact('patient', 'visits'));
    }
}

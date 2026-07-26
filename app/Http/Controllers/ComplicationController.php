<?php

namespace App\Http\Controllers;

use App\Models\Complication;
use App\Models\Patient;
use Illuminate\Http\Request;

class ComplicationController extends Controller
{
    public function create(Patient $patient)
    {
        return view('complications.create', compact('patient'));
    }

    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'type' => 'required|in:antenatal,postnatal_maternal,neonatal',
            'description' => 'required|string',
            'date_identified' => 'required|date',
        ]);

        $validated['patient_id'] = $patient->id;
        $validated['recorded_by'] = auth()->id();
        $validated['high_risk_flag'] = true; // any recorded complication marks patient high-risk

        Complication::create($validated);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Complication recorded successfully.');
    }
}

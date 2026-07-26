<?php

namespace App\Http\Controllers;

use App\Models\FamilyPlanningRecord;
use App\Models\Patient;
use Illuminate\Http\Request;

class FamilyPlanningController extends Controller
{
    public function create(Patient $patient)
    {
        return view('family-planning.create', compact('patient'));
    }

    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'counselling_date' => 'required|date',
            'method_discussed' => 'nullable|string|max:255',
            'method_adopted' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['patient_id'] = $patient->id;
        $validated['recorded_by'] = auth()->id();

        FamilyPlanningRecord::create($validated);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Family planning record saved successfully.');
    }
}
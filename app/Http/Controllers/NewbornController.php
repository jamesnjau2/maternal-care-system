<?php

namespace App\Http\Controllers;

use App\Models\Newborn;
use App\Models\Patient;
use Illuminate\Http\Request;

class NewbornController extends Controller
{
    public function create(Patient $patient)
    {
        return view('newborns.create', compact('patient'));
    }

    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'date_of_birth' => 'required|date',
            'weight' => 'required|numeric|min:0',
            'sex' => 'required|in:male,female',
            'feeding_method' => 'required|in:breastfeeding,formula,mixed',
            'apgar_score_1min' => 'nullable|integer|min:0|max:10',
            'apgar_score_5min' => 'nullable|integer|min:0|max:10',
            'notes' => 'nullable|string',
        ]);

        $validated['patient_id'] = $patient->id;
        $validated['recorded_by'] = auth()->id();

        Newborn::create($validated);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Newborn record saved successfully.');
    }
}

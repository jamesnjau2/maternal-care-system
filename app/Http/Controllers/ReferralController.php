<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Referral;
use Illuminate\Http\Request;
use App\Services\AuditLogger;
class ReferralController extends Controller
{
    public function create(Patient $patient)
    {
        $complications = $patient->complications()->orderBy('date_identified', 'desc')->get();
        return view('referrals.create', compact('patient', 'complications'));
    }

    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'complication_id' => 'nullable|exists:complications,id',
            'reason' => 'required|string|max:255',
            'receiving_facility' => 'required|string|max:255',
            'referral_date' => 'required|date',
            'outcome' => 'required|in:pending,admitted,treated_and_returned,deceased',
        ]);

        $validated['patient_id'] = $patient->id;
        $validated['recorded_by'] = auth()->id();

        $referral = Referral::create($validated);
        AuditLogger::log('created', 'Referral', $referral->id, "Recorded referral for patient ID {$patient->id}");
        return redirect()->route('patients.show', $patient)
            ->with('success', 'Referral recorded successfully.');
    }
}
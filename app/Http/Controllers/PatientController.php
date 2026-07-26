<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Patient;
use Illuminate\Http\Request;
use App\Services\AuditLogger;

class PatientController extends Controller
{
    // List all patients
    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('patient_id', 'like', "%{$search}%")
                  ->orWhere('contact', 'like', "%{$search}%");
            });
        }

        $patients = $query->orderBy('name')->paginate(15);

        return view('patients.index', compact('patients'));
    }

    // Show registration form
    public function create()
    {
        $facilities = Facility::orderBy('name')->get();
        return view('patients.create', compact('facilities'));
    }

    // Save new patient
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'id_number' => 'required|string|max:20|unique:patients,id_number',
            'contact' => 'required|string|max:20',
            'next_of_kin' => 'required|string|max:255',
            'lmp_date' => 'nullable|date',
            'facility_id' => 'nullable|exists:facilities,id',
        ]);

        // Auto-generate patient ID and ANC card number
        $nextNumber = Patient::count() + 1;
        $validated['patient_id'] = 'PT' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        $validated['anc_card_number'] = 'ANC' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        // Auto-calculate EDD (Expected Date of Delivery) = LMP + 280 days
        if (!empty($validated['lmp_date'])) {
            $validated['edd'] = \Carbon\Carbon::parse($validated['lmp_date'])->addDays(280)->toDateString();
        }

        $patient = Patient::create($validated);

        AuditLogger::log('created', 'Patient', $patient->id, "Registered patient {$patient->name} ({$patient->patient_id})");

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Patient registered successfully.');
    }

    // Show a single patient profile
    public function show(Patient $patient)
    {
        $visits = $patient->antenatalVisits()->orderBy('visit_date', 'desc')->get();
        return view('patients.show', compact('patient', 'visits'));
    }
}
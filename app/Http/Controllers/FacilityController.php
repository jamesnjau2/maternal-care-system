<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::withCount('patients')->orderBy('name')->get();
        return view('facilities.index', compact('facilities'));
    }

    public function create()
    {
        return view('facilities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|in:1,2',
            'location' => 'nullable|string|max:255',
        ]);

        $facility = Facility::create($validated);

        AuditLogger::log('created', 'Facility', $facility->id, "Created facility: {$facility->name}");

        return redirect()->route('facilities.index')->with('success', 'Facility added successfully.');
    }

    public function edit(Facility $facility)
    {
        return view('facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|in:1,2',
            'location' => 'nullable|string|max:255',
        ]);

        $facility->update($validated);

        AuditLogger::log('updated', 'Facility', $facility->id, "Updated facility: {$facility->name}");

        return redirect()->route('facilities.index')->with('success', 'Facility updated successfully.');
    }
}
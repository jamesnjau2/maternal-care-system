<?php

namespace App\Http\Controllers;

use App\Models\AntenatalVisit;
use App\Models\Complication;
use App\Models\Newborn;
use App\Models\Patient;
use App\Models\Referral;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AntenatalVisitsExport;
use App\Exports\ComplicationsExport;

class ReportController extends Controller
{
    // Main reports landing page — pick a report type + date range
    public function index()
    {
        return view('reports.index');
    }

    // ANC visits report by date range
    public function antenatalVisits(Request $request)
    {
        $validated = $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
        ]);

        $visits = AntenatalVisit::with('patient')
            ->whereBetween('visit_date', [$validated['from'], $validated['to']])
            ->orderBy('visit_date')
            ->get();

        return view('reports.antenatal-visits', [
            'visits' => $visits,
            'from' => $validated['from'],
            'to' => $validated['to'],
        ]);
    }

    // Complications & referral report
    public function complicationsAndReferrals(Request $request)
    {
        $validated = $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
        ]);

        $complications = Complication::with(['patient', 'referral'])
            ->whereBetween('date_identified', [$validated['from'], $validated['to']])
            ->orderBy('date_identified')
            ->get();

        return view('reports.complications', [
            'complications' => $complications,
            'from' => $validated['from'],
            'to' => $validated['to'],
        ]);
    }

    // Maternal & neonatal outcomes report
    public function outcomes(Request $request)
    {
        $validated = $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
        ]);

        $newborns = Newborn::with('patient')
            ->whereBetween('date_of_birth', [$validated['from'], $validated['to']])
            ->orderBy('date_of_birth')
            ->get();

        $referrals = Referral::with('patient')
            ->whereBetween('referral_date', [$validated['from'], $validated['to']])
            ->orderBy('referral_date')
            ->get();

        return view('reports.outcomes', [
            'newborns' => $newborns,
            'referrals' => $referrals,
            'from' => $validated['from'],
            'to' => $validated['to'],
        ]);
    }

    // PDF export — antenatal visits
    public function exportAntenatalVisitsPdf(Request $request)
    {
        $validated = $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
        ]);

        $visits = AntenatalVisit::with('patient')
            ->whereBetween('visit_date', [$validated['from'], $validated['to']])
            ->orderBy('visit_date')
            ->get();

        $pdf = Pdf::loadView('reports.pdf.antenatal-visits', [
            'visits' => $visits,
            'from' => $validated['from'],
            'to' => $validated['to'],
        ]);

        return $pdf->download('antenatal-visits-report.pdf');
    }

    // Excel export — antenatal visits
    public function exportAntenatalVisitsExcel(Request $request)
    {
        $validated = $request->validate([
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
        ]);

        return Excel::download(
            new AntenatalVisitsExport($validated['from'], $validated['to']),
            'antenatal-visits-report.xlsx'
        );
    }

    // Facility dashboard with key indicators
    public function dashboard()
    {
        $ancCoverage = Patient::whereHas('antenatalVisits')->count();
        $totalPatients = Patient::count();
        $highRiskCount = Complication::where('high_risk_flag', true)->distinct('patient_id')->count('patient_id');
        $deliveriesCount = Newborn::count();

        return view('reports.dashboard', compact(
            'ancCoverage', 'totalPatients', 'highRiskCount', 'deliveriesCount'
        ));
    }
}

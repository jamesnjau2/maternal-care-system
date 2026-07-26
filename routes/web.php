<?php

use App\Http\Controllers\AntenatalVisitController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComplicationController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\NewbornController;
use App\Http\Controllers\FamilyPlanningController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\FacilityController;




Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
Route::middleware(['auth'])->group(function () {
    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
    Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
    Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');

    Route::get('/patients/{patient}/visits', [AntenatalVisitController::class, 'index'])->name('visits.index');
    Route::get('/patients/{patient}/visits/create', [AntenatalVisitController::class, 'create'])->name('visits.create');
    Route::post('/patients/{patient}/visits', [AntenatalVisitController::class, 'store'])->name('visits.store');
});
    Route::get('/patients/{patient}/visits', [AntenatalVisitController::class, 'index'])->name('visits.index');
    Route::get('/patients/{patient}/visits/create', [AntenatalVisitController::class, 'create'])->name('visits.create');
    Route::post('/patients/{patient}/visits', [AntenatalVisitController::class, 'store'])->name('visits.store');
   

    Route::get('/patients/{patient}/complications/create', [ComplicationController::class, 'create'])->name('complications.create');
    Route::post('/patients/{patient}/complications', [ComplicationController::class, 'store'])->name('complications.store');

    Route::get('/patients/{patient}/referrals/create', [ReferralController::class, 'create'])->name('referrals.create');
    Route::post('/patients/{patient}/referrals', [ReferralController::class, 'store'])->name('referrals.store');

    Route::get('/patients/{patient}/newborns/create', [NewbornController::class, 'create'])->name('newborns.create');
    Route::post('/patients/{patient}/newborns', [NewbornController::class, 'store'])->name('newborns.store');

    Route::get('/patients/{patient}/family-planning/create', [FamilyPlanningController::class, 'create'])->name('family-planning.create');
    Route::post('/patients/{patient}/family-planning', [FamilyPlanningController::class, 'store'])->name('family-planning.store'); 
    Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/antenatal-visits', [ReportController::class, 'antenatalVisits'])->name('antenatal-visits');
    Route::get('/complications', [ReportController::class, 'complicationsAndReferrals'])->name('complications');
    Route::get('/outcomes', [ReportController::class, 'outcomes'])->name('outcomes');
    Route::get('/antenatal-visits/export/pdf', [ReportController::class, 'exportAntenatalVisitsPdf'])->name('antenatal-visits.pdf');
    Route::get('/antenatal-visits/export/excel', [ReportController::class, 'exportAntenatalVisitsExcel'])->name('antenatal-visits.excel');


});
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
use App\Http\Controllers\ProfileController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('users')->name('users.')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('update');
});
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/2fa/setup', [TwoFactorController::class, 'setup'])->name('2fa.setup');
    Route::post('/2fa/enable', [TwoFactorController::class, 'enable'])->name('2fa.enable');
    Route::post('/2fa/disable', [TwoFactorController::class, 'disable'])->name('2fa.disable');
    Route::get('/2fa/verify', [TwoFactorController::class, 'verify'])->name('2fa.verify');
    Route::post('/2fa/check', [TwoFactorController::class, 'check'])->name('2fa.check');
});
Route::middleware(['auth', 'role:admin', '2fa'])->group(function () {
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});
Route::middleware(['auth', 'role:admin', '2fa'])->prefix('users')->name('users.')->group(function () {
});
Route::middleware(['auth', 'role:admin,facility_manager'])->prefix('facilities')->name('facilities.')->group(function () {
    Route::get('/', [FacilityController::class, 'index'])->name('index');
    Route::get('/create', [FacilityController::class, 'create'])->name('create');
    Route::post('/', [FacilityController::class, 'store'])->name('store');
    Route::get('/{facility}/edit', [FacilityController::class, 'edit'])->name('edit');
    Route::put('/{facility}', [FacilityController::class, 'update'])->name('update');
});
require __DIR__.'/auth.php';
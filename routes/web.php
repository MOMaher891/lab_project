<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Livewire\Settings\ManageSettings;
use App\Livewire\Tests\ManageTests;
use App\Livewire\Patients\PatientList;
use App\Livewire\Patients\PatientTimeline;
use App\Livewire\Results\EnterResults;
use App\Livewire\Visits\CreateVisit;
use App\Livewire\Offers\ManageOffers;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Client-Facing Landing Page
Route::view('/', 'welcome')->name('home');

// Authenticated Medical Staff Portal
Route::middleware(['auth'])->group(function () {

    // Main Control Panel (requires email verification if active)
    Route::view('/dashboard', 'dashboard')
        ->middleware(['verified'])
        ->name('dashboard');

    // User Profile Management
    Route::view('/profile', 'profile')->name('profile');

    // Patient Directory & History Timeline
    Route::prefix('patients')->group(function () {
        Route::get('/', PatientList::class)->name('patients');
        Route::get('/{patient}/timeline', PatientTimeline::class)->name('patients.timeline');
    });

    // Laboratory Visits, Invoicing & Results Entry
    Route::prefix('visits')->group(function () {
        Route::get('/create', CreateVisit::class)->name('visits.create');
        Route::get('/{visit}/results', EnterResults::class)->name('visits.results');
        Route::get('/{visit}/report', [ReportController::class, 'generatePDF'])->name('visits.report');
    });

    // Medical Tests & Pricing Management
    Route::get('/tests', ManageTests::class)->name('tests');

    // Marketing Offers & Packages
    Route::get('/offers', ManageOffers::class)->name('offers');

    // Lab System Settings & Customization
    Route::get('/settings', ManageSettings::class)->name('settings');
});

// Authentication System Routes
require __DIR__.'/auth.php';


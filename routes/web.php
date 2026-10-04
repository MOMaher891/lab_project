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

// Dynamic Sitemap for Search Engine Crawlers (Googlebot, Bingbot)
Route::get('/sitemap.xml', function () {
    $content = '<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>' . url('/') . '</loc>
        <lastmod>' . date('Y-m-d') . '</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
</urlset>';

    return response($content, 200)
        ->header('Content-Type', 'application/xml; charset=utf-8');
})->name('sitemap');

// Media & Storage Asset Serving (Bypasses all Apache symlink & 403 Forbidden permission issues)
Route::get('/media/{path}', function ($path) {
    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    if (!$disk->exists($path)) {
        abort(404);
    }
    
    $fullPath = $disk->path($path);
    $mimeType = $disk->mimeType($path) ?: 'application/octet-stream';

    if (str_ends_with(strtolower($path), '.svg')) {
        $mimeType = 'image/svg+xml';
    }

    return response()->file($fullPath, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('media.file');

Route::get('/storage/{path}', function ($path) {
    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    if (!$disk->exists($path)) {
        abort(404);
    }
    
    $fullPath = $disk->path($path);
    $mimeType = $disk->mimeType($path) ?: 'application/octet-stream';

    if (str_ends_with(strtolower($path), '.svg')) {
        $mimeType = 'image/svg+xml';
    }

    return response()->file($fullPath, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('storage.fallback');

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


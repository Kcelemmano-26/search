<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminScraperController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\OpportunitySearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('opportunities.search');
});

Route::get('/opportunities', OpportunitySearchController::class)->name('opportunities.search');
Route::resource('alerts', AlertController::class)->only(['index', 'create', 'store', 'destroy']);

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::post('/scrapers/run', [AdminScraperController::class, 'run'])->name('scrapers.run');
    Route::post('/duplicates/remove', [AdminScraperController::class, 'removeDuplicates'])->name('duplicates.remove');
});

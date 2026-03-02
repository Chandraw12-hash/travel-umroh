<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index']);
// Route baru untuk detail paket
Route::get('/package/{slug}', [HomeController::class, 'show'])->name('package.show');
// Grouping route admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('packages', AdminPackageController::class);
});

<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FileEncryptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing_page');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Redirect /biodata to /biodata/create
Route::get('/biodata', function () {
    return redirect('/biodata/create');
})->middleware(['auth', 'verified'])->name('biodata');

// Route for biodata create page
Route::get('/biodata/create', function () {
    return view('biodata.create');
})->middleware(['auth', 'verified'])->name('biodata.create');

// Route for biodata update page
Route::get('/biodata/update', function () {
    return view('biodata.update');
})->middleware(['auth', 'verified'])->name('biodata.update');

Route::get('/download/{algo}/{type}/{id}', [FileEncryptionController::class, 'download'])->middleware(['auth']);

require __DIR__ . '/auth.php';

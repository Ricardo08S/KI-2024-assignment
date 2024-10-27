<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FileEncryptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing_page');
});

Route::get('/friends', function () {
    return view('friends');
});

Route::get('/inbox', function () {
    return view('inbox');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [FileEncryptionController::class, 'dashboard'])->name('dashboard');

    Route::get('/biodata/create', [FileEncryptionController::class, 'create'])->name('biodata.create');
    Route::post('/biodata/create', [FileEncryptionController::class, 'store']);

    Route::get('/biodata/update', [FileEncryptionController::class, 'edit']);
    Route::post('/biodata/update', [FileEncryptionController::class, 'update']);

    Route::get('/download/{algo}/{type}/{id}', [FileEncryptionController::class, 'download'])->name('file.download');



    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
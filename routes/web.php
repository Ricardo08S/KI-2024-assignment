<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FileEncryptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing_page');
});

Route::get('/dashboard', function () {
    return view('dashboard');
    Route::get('/home/profile', [FileEncryptionController::class, 'profile'])->middleware(['auth'])->name('profile');
    Route::get('/home/download', [FileEncryptionController::class, 'downloadPage'])->middleware(['auth'])->name('download');
    Route::get('/download/{algo}/{type}/{id}', [FileEncryptionController::class, 'download'])->middleware(['auth']);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/retrieve', function () {
    return view('retrieve');
   
})->middleware(['auth', 'verified'])->name('retrieve');



Route::get('/upload', function () {
    return view('upload');
});



require __DIR__ . '/auth.php';

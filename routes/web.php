<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FileEncryptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing_page');
});



Route::get('/inbox', function () {
    return view('inbox');
});

Route::get('/data/firstname', function () {
    return view('data.firstname');
});
Route::get('/data/lastname', function () {
    return view('data.lastname');
});
Route::get('/data/nik', function () {
    return view('data.nik');
});
Route::get('/data/idcard', function () {
    return view('data.idcard');
});
Route::get('/data/document', function () {
    return view('data.document');
});
Route::get('/data/video', function () {
    return view('data.video');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [FileEncryptionController::class, 'dashboard'])->name('dashboard');

    Route::get('/biodata/create', [FileEncryptionController::class, 'create'])->name('biodata.create');
    Route::post('/biodata/create', [FileEncryptionController::class, 'store']);

    Route::get('/biodata/update', [FileEncryptionController::class, 'edit']);
    Route::post('/biodata/update', [FileEncryptionController::class, 'update']);

    Route::get('/download/{algo}/{type}/{id}', [FileEncryptionController::class, 'download'])->name('file.download');

    Route::get('/friends', [FileEncryptionController::class, 'seeFriends'])->name('friends');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
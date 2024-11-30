<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FileEncryptionController;
use App\Http\Controllers\PDFController;


Route::get('/', function () {
    return view('landing_page');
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
    // Tampilan Dashboard
    Route::get('/dashboard', [FileEncryptionController::class, 'dashboard'])->name('dashboard');

    // 
    Route::get('/biodata/create', [FileEncryptionController::class, 'create'])->name('biodata.create');
    Route::post('/biodata/create', [FileEncryptionController::class, 'store']);
    Route::get('/biodata/update', [FileEncryptionController::class, 'edit']);
    Route::post('/biodata/update', [FileEncryptionController::class, 'update']);

    Route::get('/download/{algo}/{type}/{id}', [FileEncryptionController::class, 'download'])->name('file.download');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/friends', [FileEncryptionController::class, 'seeFriends'])->name('friends');

    Route::get('/data/firstname/{id}', [DataController::class, 'firstname']);
    Route::get('/data/lastname/{id}', [DataController::class, 'lastname']);
    Route::get('/data/nik/{id}', [DataController::class, 'nik']);
    Route::get('/data/idcard/{id}', [DataController::class, 'idcard']);
    Route::get('/data/document/{id}', [DataController::class, 'document']);
    Route::get('/data/video/{id}', [DataController::class, 'video']);

    Route::post('/data/firstnames/{id}', [DataController::class, 'decrypt_rsa']);
    Route::post('/data/lastnames/{id}', [DataController::class, 'decrypt_rsa']);
    Route::post('/data/niks/{id}', [DataController::class, 'decrypt_rsa']);
    Route::post('/data/idcards/{id}', [DataController::class, 'decrypt_rsa']);
    Route::post('/data/documents/{id}', [DataController::class, 'decrypt_rsa']);
    Route::post('/data/videos/{id}', [DataController::class, 'decrypt_rsa']);

    Route::post('/data/firstnames_iv/{id}', [DataController::class, 'decrypt_rsa']);
    Route::post('/data/lastnames_iv/{id}', [DataController::class, 'decrypt_rsa']);
    Route::post('/data/niks_iv/{id}', [DataController::class, 'decrypt_rsa']);
    Route::post('/data/idcards_iv/{id}', [DataController::class, 'decrypt_rsa']);
    Route::post('/data/documents_iv/{id}', [DataController::class, 'decrypt_rsa']);
    Route::post('/data/videos_iv/{id}', [DataController::class, 'decrypt_rsa']);
    
    Route::get('/inbox', [MailController::class, 'inbox']);
    Route::post('/inbox/accept/{id}', [MailController::class, 'response_inbox']);
    Route::delete('/inbox/reject/{id}', [MailController::class, 'destroy']);
    Route::post('/data/{filetype}/{id}', [MailController::class, 'create_inbox']);

    Route::post('/mail/firstname/{main_key}/{client_key}', [MailController::class, 'encrypt_firstname'])->name('mail.firstname');
    Route::post('/mail/lastname/{main_key}/{client_key}', [MailController::class, 'encrypt_lastname'])->name('mail.lastname');
    Route::post('/mail/nik/{main_key}/{client_key}', [MailController::class, 'encrypt_nik'])->name('mail.nik');
    Route::post('/mail/idcard/{main_key}/{client_key}', [MailController::class, 'encrypt_idcard'])->name('mail.idcard');
    Route::post('/mail/document/{main_key}/{client_key}', [MailController::class, 'encrypt_document'])->name('mail.document');
    Route::post('/mail/video/{main_key}/{client_key}', [MailController::class, 'encrypt_video'])->name('mail.video');

    Route::get('/user/{filetype}/{id}', [DataController::class, 'getUserData'])->name('identitas.download_req');
    Route::get('/downloads/{algo}/{type}/{id}', [DataController::class, 'download'])->name('file.download_req');

    Route::get('/sign/{id}', [PDFController::class, 'sign']);
    Route::post('/verify/{id}', [PDFController::class, 'verify']);
});

require __DIR__ . '/auth.php';
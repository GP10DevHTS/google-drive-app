<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

use App\Http\Controllers\GoogleDriveController;

Route::get('/google/redirect', [GoogleDriveController::class, 'redirect'])->name('google.redirect');
Route::get('/google/callback', [GoogleDriveController::class, 'callback'])->name('google.callback');
Route::post('/google/upload', [GoogleDriveController::class, 'upload'])->name('google.upload');
Route::get('/', [GoogleDriveController::class, 'listFiles'])->name('google.files');

<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('FileManagerPublic');
});

Route::get('/list-files', [\App\Http\Controllers\FileController::class, 'index'])->name('list-files');
Route::post('/add-folder', [\App\Http\Controllers\FileController::class, 'addFolder'])->name('add-folder');
Route::post('/save-file', [\App\Http\Controllers\FileController::class, 'saveFile'])->name('save-file');
Route::post('/delete-file', [\App\Http\Controllers\FileController::class, 'onDelete'])->name('delete-file');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\MyLoginController;
use App\Http\Controllers\MySignupController;
use App\Http\Controllers\NoteController;

Route::get('/login', [MyLoginController::class, 'create'])->name('login');
Route::post('/login', [MyLoginController::class, 'store']);

Route::get('/signup', [MySignupController::class, 'create'])->name('signup');
Route::post('/signup', [MySignupController::class, 'store']);

Route::middleware('auth')->group(function () {
    Route::get('/', [NoteController::class, 'index'])->name('notes.index');
    Route::get('/notes/create', [NoteController::class, 'create'])->name('notes.create');
    Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::get('/notes/{note}', [NoteController::class, 'show'])->name('notes.show');
    Route::get('/notes/{note}/edit', [NoteController::class, 'edit'])->name('notes.edit');
    Route::put('/notes/{note}', [NoteController::class, 'update'])->name('notes.update');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');

    Route::post('/logout', function() {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');
});
<?php

use App\Http\Controllers\QuantumNoteController;
use App\Http\Controllers\QuantumTopicController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('quantum-topics.index'))->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::resource('quantum-topics', QuantumTopicController::class);
Route::patch('quantum-topics/{quantumTopic}/bookmark', [QuantumTopicController::class, 'toggleBookmark'])
    ->name('quantum-topics.bookmark');
Route::post('quantum-topics/{quantumTopic}/complete', [QuantumTopicController::class, 'markCompleted'])
    ->name('quantum-topics.complete');
Route::post('quantum-topics/{quantumTopic}/notes', [QuantumNoteController::class, 'store'])
    ->name('quantum-topics.notes.store');
Route::delete('quantum-topics/{quantumTopic}/notes/{note}', [QuantumNoteController::class, 'destroy'])
    ->name('quantum-topics.notes.destroy');

Route::get('kiya', function () {
    return view('kiya');
});

require __DIR__.'/settings.php';

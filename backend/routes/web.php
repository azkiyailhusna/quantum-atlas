<?php

use App\Http\Controllers\LearningPathController;
use App\Http\Controllers\QuantumNoteController;
use App\Http\Controllers\QuantumQuizController;
use App\Http\Controllers\QuantumTopicController;
use App\Http\Controllers\QuantumTopicExportController;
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
Route::post('quantum-topics/{quantumTopic}/quizzes', [QuantumQuizController::class, 'store'])
    ->name('quantum-topics.quizzes.store');
Route::post('quantum-topics/{quantumTopic}/quizzes/{quiz}/check', [QuantumQuizController::class, 'check'])
    ->name('quantum-topics.quizzes.check');
Route::delete('quantum-topics/{quantumTopic}/quizzes/{quiz}', [QuantumQuizController::class, 'destroy'])
    ->name('quantum-topics.quizzes.destroy');

Route::resource('learning-paths', LearningPathController::class)->only(['index', 'show']);
Route::get('quantum-topics/{quantumTopic}/export', [QuantumTopicExportController::class, 'show'])
    ->name('quantum-topics.export');
Route::get('api/quantum-topics', [QuantumTopicExportController::class, 'index'])
    ->name('api.quantum-topics.index');

Route::get('kiya', function () {
    return view('kiya');
});

require __DIR__.'/settings.php';
